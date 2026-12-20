<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Verify Your Email — Inana Dollar App</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f4;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#111111;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f4f4f4;padding:32px 14px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:520px;background-color:#ffffff;border-radius:20px;overflow:hidden;border:1px solid #e5e5e5;">
          <!-- Header -->
          <tr>
            <td style="background-color:#000000;padding:28px 32px;text-align:center;">
              <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center">
                <tr>
                  <td style="font-size:28px;font-weight:900;letter-spacing:-0.03em;color:#ffffff;font-family:'Montserrat','Segoe UI',Arial,sans-serif;">
                    <span style="display:inline-block;width:12px;height:12px;border-radius:50%;background-color:#f7ee18;margin-right:8px;vertical-align:middle;"></span>inana
                  </td>
                </tr>
              </table>
              <p style="margin:8px 0 0 0;font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#f7ee18;">
                Inana Dollar App
              </p>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:36px 32px 28px 32px;">
              <h1 style="margin:0 0 12px 0;font-size:22px;font-weight:800;color:#0a0a0a;text-align:center;">
                Email Verification
              </h1>

              <p style="margin:0 0 16px 0;font-size:15px;line-height:1.6;color:#333333;">
                Hello <strong>{{ $userName }}</strong>,
              </p>

              <p style="margin:0 0 24px 0;font-size:15px;line-height:1.6;color:#333333;">
                Thank you for registering with <strong>Inana Dollar App</strong>. Please enter the 4-digit verification code below to verify your email address and activate your account:
              </p>

              <!-- 4-Digit Code Box -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 24px 0;">
                <tr>
                  <td align="center" style="background-color:#0a0a0a;border-radius:16px;padding:24px 16px;border:2px solid #f7ee18;">
                    <div style="font-size:40px;font-weight:900;letter-spacing:16px;color:#f7ee18;font-family:'Courier New',Courier,monospace;padding-left:16px;">
                      {{ $code }}
                    </div>
                  </td>
                </tr>
              </table>

              <!-- 10-minute expiration notice -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 20px 0;">
                <tr>
                  <td style="background-color:#fefce8;border:1px solid #facc15;border-radius:12px;padding:14px 16px;font-size:13.5px;line-height:1.5;color:#713f12;">
                    <strong>Expires in {{ $expiresMinutes }} minutes.</strong>
                    For your protection, this verification code can only be used once and will automatically expire after {{ $expiresMinutes }} minutes.
                  </td>
                </tr>
              </table>

              <!-- Security Warning -->
              <p style="margin:0 0 14px 0;font-size:13.5px;line-height:1.6;color:#444444;">
                <strong>Security Notice:</strong> Never share this verification code with anyone, including anyone claiming to be from Inana Dollar App support. We will never ask you for this code by phone, SMS, or chat.
              </p>

              <p style="margin:0;font-size:13px;line-height:1.6;color:#777777;">
                If you did not create an Inana Dollar App account, you can safely ignore this email.
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color:#f7f7f7;border-top:1px solid #e5e5e5;padding:18px 32px;text-align:center;">
              <p style="margin:0;font-size:12px;color:#666666;">
                &copy; {{ date('Y') }} Inana Dollar App. All rights reserved.
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
