<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #374151;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            padding: 30px 0;
        }
        .emoji {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #10b981;
            margin: 0;
        }
        .content {
            background: #f3f4f6;
            padding: 30px;
            border-radius: 12px;
            margin: 20px 0;
        }
        .streak {
            background: linear-gradient(135deg, #10b981, #14b8a6);
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
        }
        .streak-number {
            font-size: 32px;
            font-weight: bold;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #10b981, #14b8a6);
            color: white;
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="emoji">📖</div>
        <h1 class="title">Time to Write!</h1>
    </div>

    <div class="content">
        <p>Hi {{ $user->name }},</p>

        <p>You haven't written in your journal today yet. Don't break the chain!</p>

        @if($user->current_streak > 0)
        <div class="streak">
            <div>🔥 Current Streak</div>
            <div class="streak-number">{{ $user->current_streak }} day{{ $user->current_streak > 1 ? 's' : '' }}</div>
        </div>
        <p style="text-align: center;">Keep it going! Write something today to maintain your streak.</p>
        @else
        <p>Start building your writing habit today. Even a few sentences count!</p>
        @endif

        <div style="text-align: center;">
            <a href="{{ url('/entries/create') }}" class="button">✏️ Write Now</a>
        </div>
    </div>

    <div class="footer">
        <p>This is your daily writing reminder. You can manage your notification preferences in your profile settings.</p>
    </div>
</body>
</html>
