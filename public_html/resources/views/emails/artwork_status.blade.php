<!DOCTYPE html>
<html>
<head>
    <title>Artwork Status Update</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2>Hello {{ $artwork->artist->name }},</h2>
    
    <p>Your artwork <strong>"{{ $artwork->title }}"</strong> has been reviewed by our team.</p>
    
    @if($status === 'approved')
        <p style="color: green; font-weight: bold;">Good news! Your artwork has been approved and is now live on BoardsLand.</p>
    @else
        <p style="color: red; font-weight: bold;">Unfortunately, your artwork has been {{ $status }}.</p>
        
        @if($reason)
            <div style="background-color: #f8d7da; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <strong>Reason from Admin:</strong><br>
                {{ $reason }}
            </div>
            <p>You can edit your artwork from your dashboard and resubmit it for review.</p>
        @endif
    @endif
    
    <br>
    <p>Best regards,<br>The BoardsLand Team</p>
</body>
</html>