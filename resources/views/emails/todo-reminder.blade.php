<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Reminder</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 14px; color: #1a1a2e; background: #f4f5f7; margin: 0; padding: 20px; }
        .card { background: #fff; border: 1px solid #dde1e7; border-radius: 4px; max-width: 480px; margin: 0 auto; padding: 28px; }
        .logo { font-size: 15px; font-weight: 700; color: #1a1a2e; margin-bottom: 20px; }
        h1 { font-size: 16px; font-weight: 600; margin-bottom: 8px; }
        p { font-size: 13px; color: #444; line-height: 1.6; margin-bottom: 12px; }
        .task-box { background: #f7f8fa; border: 1px solid #e4e7ec; border-radius: 4px; padding: 14px; margin: 16px 0; }
        .task-title { font-size: 14px; font-weight: 600; color: #1a1a2e; margin-bottom: 6px; }
        .task-meta { font-size: 12px; color: #666; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 500; margin-right: 4px; }
        .badge-high { background: #fde8e8; color: #c0392b; }
        .badge-medium { background: #fff3cd; color: #856404; }
        .badge-low { background: #f0f0f0; color: #666; }
        .btn { display: inline-block; padding: 8px 18px; background: #4a6cf7; color: #fff; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: 600; margin-top: 8px; }
        .footer { font-size: 11px; color: #aaa; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">✓ TaskFlow</div>

        <h1>Task due tomorrow</h1>
        <p>Hi {{ $todo->user->first_name }}, this is a reminder that the following task is due tomorrow.</p>

        <div class="task-box">
            <div class="task-title">{{ $todo->title }}</div>
            <div class="task-meta">
                Due: {{ $todo->due_date->format('l, F j, Y') }}
                @if($todo->priority)
                    &nbsp;·&nbsp;
                    <span class="badge badge-{{ $todo->priority }}">{{ ucfirst($todo->priority) }}</span>
                @endif
                @if($todo->category)
                    &nbsp;·&nbsp; {{ $todo->category->name }}
                @endif
            </div>
            @if($todo->description)
                <p style="margin-top: 8px; margin-bottom: 0; font-size: 12px; color: #666;">{{ $todo->description }}</p>
            @endif
        </div>

        <a href="{{ url('/todos') }}" class="btn">View My Tasks</a>

        <div class="footer">
            You received this email because you have a task due tomorrow in TaskFlow.<br>
            To stop reminders, remove the due date from your task.
        </div>
    </div>
</body>
</html>
