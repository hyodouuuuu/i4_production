<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #dc2626, #991b1b);
            color: white;
            padding: 24px;
            border-radius: 12px 12px 0 0;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
        }
        .content {
            background: #fff;
            padding: 24px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }
        .content p {
            margin: 0 0 16px 0;
            white-space: pre-wrap;
        }
        .footer {
            background: #f9fafb;
            padding: 16px 24px;
            border: 1px solid #e5e7eb;
            border-top: none;
            border-radius: 0 0 12px 12px;
            font-size: 12px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
            <tr>
                <td style="vertical-align: middle; padding-right: 12px;">
                    <img src="{{ rtrim(config('app.url'), '/') }}/images/logoi4.png" alt="Logo I4 Indonesia" width="48" height="48" style="display: block; width: 48px; height: 48px; max-width: 48px; border: 0; background-color: #ffffff; border-radius: 8px; padding: 4px;">
                </td>
                <td style="vertical-align: middle; text-align: left;">
                    <h1 style="margin: 0; font-size: 20px; line-height: 1.3; color: #ffffff;">I4 Indonesia</h1>
                    <p style="margin: 2px 0 0 0; font-size: 12px; color: #fee2e2; line-height: 1.2;">Ikatan Ilmuwan Indonesia Internasional</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <h2 style="margin: 0 0 16px 0; color: #1f2937;">{{ $subject }}</h2>

        @if(!empty($imageUrl))
            <img src="{{ $imageUrl }}" alt="{{ $subject }}" width="552" style="display: block; width: 100%; max-width: 552px; height: auto; border: 0; border-radius: 8px; margin: 0 0 20px 0;">
        @endif

        <div style="word-wrap: break-word;">{!! $broadcastBody !!}</div>

        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 24px 0;">

        <p style="font-size: 14px; color: #6b7280; margin: 0;">
            Dikirim oleh: {{ $fromName }}<br>
            {{ config('app.name') }}
        </p>
    </div>

    <div class="footer">
        Email ini dikirim secara otomatis oleh sistem I4 Indonesia. Mohon jangan membalas email ini.<br>
        {{ config('app.url') }}
    </div>
</body>
</html>
