<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImageSettingsRequest;
use App\Http\Requests\StoreNotificationSettingsRequest;
use App\Http\Requests\StoreSettingsRequest;
use App\Http\Requests\StoreSmtpSettingsRequest;
use App\Http\Requests\StoreTaxSettingsRequest;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class SettingController extends Controller
{
    public function __construct(private readonly SettingService $settings) {}

    /**
     * Landing route: keep the historical settings.index entry point working by
     * sending it to the General settings tab.
     */
    public function index()
    {
        abort_if(Gate::denies('access_settings'), 403);

        return redirect()->route('settings.general');
    }

    public function general()
    {
        abort_if(Gate::denies('access_settings'), 403);

        $settings = $this->settings->current();

        return view('setting.general', compact('settings'));
    }

    public function update(StoreSettingsRequest $request)
    {
        $data = [
            'company_name' => $request->company_name,
            'client_name' => $request->client_name,
            'client_description' => $request->client_description,
            'client_promotion' => $request->client_promotion,
            'platform_description' => $request->platform_description,
            'platform_promotion' => $request->platform_promotion,
            'company_email' => $request->company_email,
            'company_phone' => $request->company_phone,
            'notification_email' => $request->notification_email,
            'company_address' => $request->company_address,
            'company_tax_id' => $request->company_tax_id,
            'fiscal_stamp_amount' => $request->fiscal_stamp_amount,
            'invoice_legal_mention' => $request->invoice_legal_mention,
            'default_currency_id' => $request->default_currency_id,
            'default_currency_position' => $request->default_currency_position,
        ];

        $this->settings->update($data, [
            'client_logo' => $request->file('client_logo'),
        ], $request->boolean('remove_client_logo') ? ['client_logo'] : []);

        session()->flash('info', trans('setting.settings-updated'));

        return redirect()->route('settings.general');
    }

    public function images()
    {
        abort_if(Gate::denies('access_settings'), 403);

        $settings = $this->settings->current();

        return view('setting.images', compact('settings'));
    }

    public function updateImages(StoreImageSettingsRequest $request)
    {
        $this->settings->update([], [
            'default_product_image' => $request->file('default_product_image'),
            'default_category_image' => $request->file('default_category_image'),
            'default_supplier_image' => $request->file('default_supplier_image'),
            'default_customer_image' => $request->file('default_customer_image'),
        ]);

        session()->flash('info', trans('setting.settings-updated'));

        return redirect()->route('settings.images');
    }

    public function tax()
    {
        abort_if(Gate::denies('access_settings'), 403);

        $settings = $this->settings->current();

        return view('setting.tax', compact('settings'));
    }

    public function updateTax(StoreTaxSettingsRequest $request)
    {
        $this->settings->update([
            'purchase_tax_mode' => $request->purchase_tax_mode,
            'sale_tax_mode' => $request->sale_tax_mode,
        ]);

        session()->flash('info', trans('setting.settings-updated'));

        return redirect()->route('settings.tax');
    }

    public function notifications()
    {
        abort_if(Gate::denies('access_settings'), 403);

        $settings = $this->settings->current();

        return view('setting.notifications', compact('settings'));
    }

    public function updateNotifications(StoreNotificationSettingsRequest $request)
    {
        $this->settings->update([
            'notification_types' => array_values($request->validated('notification_types') ?? []),
        ]);

        session()->flash('info', trans('setting.settings-updated'));

        return redirect()->route('settings.notifications');
    }

    public function pos()
    {
        abort_if(Gate::denies('access_settings'), 403);

        $settings = $this->settings->current();

        return view('setting.pos', compact('settings'));
    }

    public function updatePos(Request $request)
    {
        abort_if(Gate::denies('access_settings'), 403);

        $this->settings->update([
            'pos_discount_enabled' => $request->boolean('pos_discount_enabled'),
            'pos_shipping_enabled' => $request->boolean('pos_shipping_enabled'),
        ]);

        session()->flash('info', trans('setting.settings-updated'));

        return redirect()->route('settings.pos');
    }

    public function mail()
    {
        abort_if(Gate::denies('access_settings'), 403);

        $settings = $this->settings->current();

        return view('setting.mail', compact('settings'));
    }

    public function updateSmtp(StoreSmtpSettingsRequest $request)
    {
        $toReplace = [
            'MAIL_MAILER='.config('mail.mailers.smtp.host'),
            'MAIL_HOST="'.config('mail.mailers.smtp.host').'"',
            'MAIL_PORT='.config('mail.mailers.smtp.port'),
            'MAIL_FROM_ADDRESS="'.config('mail.from.address').'"',
            'MAIL_FROM_NAME="'.config('mail.from.name').'"',
            'MAIL_USERNAME="'.config('mail.mailers.smtp.username').'"',
            'MAIL_PASSWORD="'.config('mail.mailers.smtp.password').'"',
            'MAIL_ENCRYPTION="'.config('mail.mailers.smtp.encryption').'"',
        ];

        $replaceWith = [
            'MAIL_MAILER='.$request->mail_mailer,
            'MAIL_HOST="'.$request->mail_host.'"',
            'MAIL_PORT='.$request->mail_port,
            'MAIL_FROM_ADDRESS="'.$request->mail_from_address.'"',
            'MAIL_FROM_NAME="'.$request->mail_from_name.'"',
            'MAIL_USERNAME="'.$request->mail_username.'"',
            'MAIL_PASSWORD="'.$request->mail_password.'"',
            'MAIL_ENCRYPTION="'.$request->mail_encryption.'"'];

        try {
            file_put_contents(base_path('.env'), str_replace($toReplace, $replaceWith, file_get_contents(base_path('.env'))));
            Artisan::call('cache:clear');

            session()->flash('info', trans('setting.smtp-settings-updated'));
        } catch (\Exception $exception) {
            Log::error($exception);
            session()->flash('error', trans('setting.smtp-settings-update-failed'));
        }

        return redirect()->route('settings.mail');
    }
}
