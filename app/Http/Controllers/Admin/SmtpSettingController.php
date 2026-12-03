<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmtpSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

class SmtpSettingController extends Controller
{
    public function index()
    {
        $smtpSettings = SmtpSetting::query()->latest()->get();
        $activeSmtp = SmtpSetting::getActive();

        return view('admin.smtp.index', compact('smtpSettings', 'activeSmtp'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mail_mailer' => 'required|string',
            'mail_host' => 'required|string',
            'mail_port' => 'required|string',
            'mail_username' => 'required|string',
            'mail_password' => 'required|string',
            'mail_encryption' => 'nullable|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

        $isFirst = !SmtpSetting::query()->exists();

        SmtpSetting::create([
            'name' => $request->name,
            'mail_mailer' => $request->mail_mailer,
            'mail_host' => $request->mail_host,
            'mail_port' => $request->mail_port,
            'mail_username' => $request->mail_username,
            'mail_password' => $request->mail_password,
            'mail_encryption' => $request->mail_encryption,
            'mail_from_address' => $request->mail_from_address,
            'mail_from_name' => $request->mail_from_name,
            'is_active' => $isFirst,
        ]);

        if ($isFirst) {
            $this->syncActiveSettingToEnv();
        }

        Artisan::call('optimize:clear');

        return back()->with('success', 'Konfigurasi SMTP baru berhasil ditambahkan.');
    }

    public function edit(SmtpSetting $smtp)
    {
        return view('admin.smtp.edit', compact('smtp'));
    }

    public function update(Request $request, SmtpSetting $smtp)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mail_mailer' => 'required|string',
            'mail_host' => 'required|string',
            'mail_port' => 'required|string',
            'mail_username' => 'required|string',
            'mail_password' => 'nullable|string|min:1',
            'mail_encryption' => 'nullable|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

        $data = [
            'name' => $request->name,
            'mail_mailer' => $request->mail_mailer,
            'mail_host' => $request->mail_host,
            'mail_port' => $request->mail_port,
            'mail_username' => $request->mail_username,
            'mail_encryption' => $request->mail_encryption,
            'mail_from_address' => $request->mail_from_address,
            'mail_from_name' => $request->mail_from_name,
        ];

        // Only update password if provided
        if ($request->filled('mail_password')) {
            $data['mail_password'] = $request->mail_password;
        }

        $smtp->update($data);

        if ($smtp->is_active) {
            $this->syncActiveSettingToEnv();
        }

        Artisan::call('optimize:clear');

        return redirect()->route('admin.smtp.index')->with('success', 'Konfigurasi SMTP berhasil diperbarui.');
    }

    public function activate(SmtpSetting $smtp)
    {
        SmtpSetting::query()->update(['is_active' => false]);
        $smtp->update(['is_active' => true]);

        $this->syncActiveSettingToEnv();
        Artisan::call('optimize:clear');

        return back()->with('success', 'Konfigurasi SMTP default berhasil diaktifkan.');
    }

    public function destroy(SmtpSetting $smtp)
    {
        $wasActive = $smtp->is_active;
        $smtp->delete();

        if ($wasActive) {
            $next = SmtpSetting::query()->first();
            if ($next) {
                $next->update(['is_active' => true]);
            }
            $this->syncActiveSettingToEnv();
        }

        Artisan::call('optimize:clear');

        return back()->with('success', 'Konfigurasi SMTP berhasil dihapus.');
    }

    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        try {
            Mail::raw('Ini adalah pesan ujicoba konfigurasi SMTP dari sistem I4 Indonesia.', function ($message) use ($request) {
                $message->to($request->test_email)->subject('Test Konfigurasi SMTP');
            });

            return back()->with('success', 'Email ujicoba berhasil dikirim ke ' . $request->test_email);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }

    private function syncActiveSettingToEnv(): void
    {
        $smtp = SmtpSetting::getActive();
        if (!$smtp) {
            return;
        }

        $this->updateEnv([
            'MAIL_MAILER' => $smtp->mail_mailer,
            'MAIL_HOST' => $smtp->mail_host,
            'MAIL_PORT' => $smtp->mail_port,
            'MAIL_USERNAME' => $smtp->mail_username,
            'MAIL_PASSWORD' => $smtp->mail_password,
            'MAIL_ENCRYPTION' => filled($smtp->mail_encryption) ? $smtp->mail_encryption : 'null',
            'MAIL_FROM_ADDRESS' => $smtp->mail_from_address,
            'MAIL_FROM_NAME' => '"' . $smtp->mail_from_name . '"',
        ]);
    }

    private function updateEnv(array $data): void
    {
        $path = base_path('.env');
        if (!file_exists($path)) {
            return;
        }

        $env = file_get_contents($path);

        foreach ($data as $key => $value) {
            if (preg_match('/^' . preg_quote($key, '/') . '=/m', $env)) {
                $env = preg_replace('/^' . preg_quote($key, '/') . '=.*/m', $key . '=' . $value, $env);
            } else {
                $env .= "\n" . $key . '=' . $value;
            }
        }

        file_put_contents($path, $env);
    }
}
