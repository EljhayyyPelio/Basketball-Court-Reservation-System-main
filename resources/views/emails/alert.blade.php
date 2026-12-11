<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color: #222; line-height: 1.5;">
    <h2 style="margin: 0 0 12px;">{{ config('app.name') }}</h2>
    <p>Hello {{ $name }}!</p>
    <p>{{ $line }}</p>
    @if(!empty($details))
        <table cellpadding="4" style="border-collapse: collapse;">
            @foreach($details as $label => $value)
                <tr>
                    <td style="color: #666;">{{ $label }}</td>
                    <td><strong>{{ $value }}</strong></td>
                </tr>
            @endforeach
        </table>
    @endif
    <p style="margin-top: 20px;">
        <a href="{{ $url }}" style="background: #212529; color: #fff; padding: 10px 16px; text-decoration: none; border-radius: 4px;">{{ $actionText }}</a>
    </p>
    <p style="color: #888; font-size: 12px;">If the button does not work, open this link: {{ $url }}</p>
</body>
</html>
