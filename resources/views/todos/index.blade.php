<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Todo List</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif; background: linear-gradient(135deg, #0f0f1e 0%, #1a1a3e 25%, #16213e 50%, #0f3460 75%, #0a1929 100%); background-size: 300% 300%; animation: gradient 15s ease infinite; min-height: 100vh; color: #f8fafc; padding: 2rem 1rem; }
            @keyframes gradient { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
            .page { display: flex; align-items: center; justify-content: center; min-height: 100vh; }
            .card { width: 100%; max-width: 700px; background: linear-gradient(135deg, rgba(26, 26, 62, 0.4) 0%, rgba(22, 33, 62, 0.4) 100%); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,.1); border-radius: 2.5rem; box-shadow: 0 40px 80px rgba(0,0,0,.6), inset 0 1px 0 rgba(255,255,255,.05); overflow: hidden; }
            .header { background: linear-gradient(135deg, rgba(15, 15, 30, 0.6) 0%, rgba(22, 33, 62, 0.6) 100%); backdrop-filter: blur(10px); padding: 3.5rem 2.5rem; color: #f8fafc; border-bottom: 1px solid rgba(255,255,255,.08); }
            .header h1 { font-size: 2.8rem; font-weight: 800; margin-bottom: .75rem; background: linear-gradient(135deg, #4a90e2 0%, #6ba3e5 50%, #88c3f0 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
            .header p { opacity: 0.9; font-size: 1.1rem; color: rgba(255,255,255,.9); }
            .content { padding: 2.5rem; }
            .form-row { display: flex; gap: .75rem; margin-bottom: 1.5rem; }
            .form-row input { flex: 1; min-width: 220px; border: 2px solid rgba(255,255,255,.1); background: rgba(255,255,255,.03); backdrop-filter: blur(10px); border-radius: 1.2rem; padding: 1.1rem 1.25rem; font-size: 1rem; color: #e8eef7; transition: all .3s; }
            .form-row input::placeholder { color: rgba(255,255,255,.6); }
            .form-row input:focus { outline: none; border-color: rgba(255,255,255,.3); background: rgba(255,255,255,.08); box-shadow: 0 0 20px rgba(100,180,255,.15); }
            .form-row button { border: none; border-radius: 1.2rem; padding: 1.1rem 1.8rem; background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%); color: white; cursor: pointer; font-weight: 700; transition: all .3s; box-shadow: 0 8px 25px rgba(74,144,226,.2); font-size: 1rem; }
            .form-row button:hover { transform: translateY(-3px); box-shadow: 0 12px 35px rgba(74,144,226,.35); }
            .tabs { display: flex; gap: 0; margin-bottom: 1.5rem; border-bottom: 2px solid rgba(255,255,255,.1); }
            .tab { padding: 1.2rem 1.8rem; font-weight: 700; color: rgba(255,255,255,.6); cursor: pointer; border-bottom: 3px solid transparent; transition: all .3s; position: relative; bottom: -2px; font-size: 0.95rem; }
            .tab:hover { color: rgba(255,255,255,.85); }
            .tab.active { color: #4a90e2; border-bottom-color: #4a90e2; }
            .tab-content { display: none; }
            .tab-content.active { display: block; animation: fadeIn 0.3s ease-in; }
            @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
            .task-list { list-style: none; }
            .task-item { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.25rem 1.5rem; background: linear-gradient(135deg, rgba(255,255,255,.03) 0%, rgba(255,255,255,.01) 100%); backdrop-filter: blur(10px); border-radius: 1.2rem; margin-bottom: 1rem; transition: all .3s; border: 1px solid rgba(255,255,255,.08); }
            .task-item:hover { background: linear-gradient(135deg, rgba(255,255,255,.06) 0%, rgba(255,255,255,.03) 100%); transform: translateX(6px); border-color: rgba(255,255,255,.15); box-shadow: 0 8px 20px rgba(74,144,226,.1); }
            .task-left { display: flex; align-items: center; gap: 1.2rem; flex: 1; }
            .checkbox { width: 28px; height: 28px; border: 2.5px solid #4a90e2; border-radius: .7rem; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all .3s; background: rgba(74,144,226,.08); flex-shrink: 0; box-shadow: 0 4px 12px rgba(74,144,226,.1); }
            .checkbox:hover { border-color: #6ba3e5; background: rgba(107,163,229,.12); }
            .task-item.completed .checkbox { background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%); border-color: #6ba3e5; box-shadow: 0 6px 20px rgba(74,144,226,.2); }
            .checkbox::after { content: '✓'; color: white; font-weight: bold; font-size: 1.4rem; display: none; }
            .task-item.completed .checkbox::after { display: block; }
            .task-title { font-size: 1.05rem; font-weight: 500; color: #f8fafc; }
            .task-item.completed .task-title { text-decoration: line-through; color: rgba(255,255,255,.5); }
            .buttons { display: flex; gap: .5rem; }
            .button { border: none; border-radius: .7rem; padding: .65rem 1rem; font-size: .9rem; cursor: pointer; font-weight: 600; transition: all .3s; }
            .button-delete { background: rgba(248,113,113,.15); color: #fca5a5; border: 1.5px solid rgba(248,113,113,.3); }
            .button-delete:hover { background: rgba(248,113,113,.25); border-color: rgba(248,113,113,.5); transform: scale(1.08); box-shadow: 0 6px 15px rgba(248,113,113,.2); }
            .empty { padding: 2.5rem 1rem; text-align: center; color: rgba(255,255,255,.65); font-size: 1.05rem; }
            .error { margin-top: 1rem; padding: 1.2rem; background: rgba(248,113,113,.15); color: #fca5a5; border-radius: 1rem; border: 1.5px solid rgba(248,113,113,.3); font-weight: 500; }
            .stats { display: flex; gap: 1.5rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,.12); }
            .stat { flex: 1; text-align: center; padding: 1rem; background: rgba(255,255,255,.03); backdrop-filter: blur(10px); border-radius: 1rem; border: 1px solid rgba(255,255,255,.08); transition: all .3s; }
            .stat:hover { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.12); }
            .stat-number { font-size: 2rem; font-weight: 800; background: linear-gradient(135deg, #4a90e2 0%, #6ba3e5 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
            .stat-label { color: rgba(255,255,255,.7); font-size: 0.95rem; margin-top: .5rem; font-weight: 600; }
        </style>
    </head>
    <body>
        <div class="page">
            <div class="card">
                <div class="header">
                    <h1>✓ Todo List</h1>
                    <p>Organize your tasks with ease</p>
                </div>
                <div class="content">
                    <form action="{{ route('tasks.store') }}" method="POST" class="form-row">
                        @csrf
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Add a new task..." autocomplete="off">
                        <button type="submit">Add</button>
                    </form>

                    @error('title')
                        <p class="error">{{ $message }}</p>
                    @enderror

                    @if ($todos->isEmpty())
                        <p class="empty">✨ No tasks yet. Add your first todo above!</p>
                    @else
                        <div class="tabs">
                            <div class="tab active" onclick="switchTab('open')">
                                📋 Open ({{ $todos->where('completed', false)->count() }})
                            </div>
                            <div class="tab" onclick="switchTab('done')">
                                ✅ Done ({{ $todos->where('completed', true)->count() }})
                            </div>
                        </div>

                        <div id="open" class="tab-content active">
                            @php $openTodos = $todos->where('completed', false); @endphp
                            @if ($openTodos->isEmpty())
                                <p class="empty">No open tasks! Great job! 🎉</p>
                            @else
                                <ul class="task-list">
                                    @foreach ($openTodos as $todo)
                                        <li class="task-item">
                                            <div class="task-left">
                                                <form action="{{ route('tasks.toggle', $todo) }}" method="POST" style="display: inline;">
                                                    @method('PATCH')
                                                    @csrf
                                                    <button type="submit" class="checkbox" title="Mark as complete"></button>
                                                </form>
                                                <span class="task-title">{{ $todo->title }}</span>
                                            </div>
                                            <form action="{{ route('tasks.destroy', $todo) }}" method="POST" style="display: inline;">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="button button-delete">Delete</button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div id="done" class="tab-content">
                            @php $doneTodos = $todos->where('completed', true); @endphp
                            @if ($doneTodos->isEmpty())
                                <p class="empty">No completed tasks yet. Keep working! 💪</p>
                            @else
                                <ul class="task-list">
                                    @foreach ($doneTodos as $todo)
                                        <li class="task-item completed">
                                            <div class="task-left">
                                                <form action="{{ route('tasks.toggle', $todo) }}" method="POST" style="display: inline;">
                                                    @method('PATCH')
                                                    @csrf
                                                    <button type="submit" class="checkbox" title="Mark as incomplete"></button>
                                                </form>
                                                <span class="task-title">{{ $todo->title }}</span>
                                            </div>
                                            <form action="{{ route('tasks.destroy', $todo) }}" method="POST" style="display: inline;">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="button button-delete">Delete</button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="stats">
                            <div class="stat">
                                <div class="stat-number">{{ $todos->count() }}</div>
                                <div class="stat-label">Total Tasks</div>
                            </div>
                            <div class="stat">
                                <div class="stat-number">{{ $todos->where('completed', false)->count() }}</div>
                                <div class="stat-label">Open</div>
                            </div>
                            <div class="stat">
                                <div class="stat-number">{{ $todos->where('completed', true)->count() }}</div>
                                <div class="stat-label">Done</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <script>
            function switchTab(tabName) {
                document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
                document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
                document.getElementById(tabName).classList.add('active');
                event.target.classList.add('active');
            }
        </script>
    </body>
</html>
