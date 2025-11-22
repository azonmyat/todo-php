<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>TODOアプリ</title>
    <style>
        .completed {
            text-decoration: line-through;
            color: gray;
        }
        .due {
            font-size: 0.9em;
            color: #aa1717ff;
        }
        body {
            font-family: sans-serif;
            text-align: center;  
            margin-top: 40px;  
        }
        form {
            margin: 20px auto;
            display: inline-flex;     
            gap: 10px;
        }
        input, button {
            padding: 6px 10px;
            font-size: 14px;
        }
        .todo-list {
            margin-top: 20px;
            text-align: center;       
        }
        .todo-list li {
            list-style: none;          
            margin: 5px 0;
        }
        .todo-item {
            border: 5px solid #0b0e22ff;   
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #f7f8f8ff;
        }
        .todo-item span {
            flex: 1;
        }
        .completed .todo-item {
            background-color: #3f61aa5d;
            text-decoration: line-through;
            color: #888;
        }

        
        .todo-item button {
            margin-left: 50px;
            padding: 4px 8px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

         
        .todo-item button[type="submit"]:nth-child(1) { background-color: #0b1053ff; color: white; }
        .todo-item button[type="submit"]:nth-child(2) { background-color: #010c0fff; color: white; } 
        .todo-item button[type="submit"]:nth-child(3) { background-color: #f44336; color: white; } 
        
        .todo-item:hover {
            background-color: #f1f1f1; 
            transform: translateY(-2px); 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
        }

        
        .completed .todo-item:hover {
            background-color: #1a0e5eff; 
        }

        
        .overdue .todo-item:hover {
            background-color: #9c1d1dff; 
        }

        
        .todo-item button:hover {
            opacity: 0.9;               
            transform: scale(1.1);      
            transition: 0.2s;            
        }
        </style>
</head>
<body>
    <h1>TODOリスト</h1>

    <!-- TODO追加フォーム -->
    <form action="/add" method="POST">
        <input type="text" name="task" placeholder="やることを入力" required>
        <input type="date" name="due_date">
        <button type="submit">追加</button>
    </form>

    <h2>やること一覧</h2>
    
    <!-- フィルターリンク -->
<div>
    <a href="/?filter=all">すべて</a> |
    <a href="/?filter=active">未完了</a> |
    <a href="/?filter=completed">完了済み</a>
</div>
    <ul>
        <?php foreach ($todos as $todo): ?>
            <li class="<?= $todo['is_completed'] ? 'completed' : '' ?>">
               
        <?php if ($todo['due_date']): ?>
                <span class="due">
                </span>
        <?php endif; ?>

        <div class="todo-item">
    <span>
        <?= htmlspecialchars($todo['task']) ?>
        <?php if (!empty($todo['due_date'])): ?>
            （期限： <?= htmlspecialchars($todo['due_date']) ?>）
        <?php endif; ?>
    </span>

            <!-- 完了トグル -->
                <form action="/complete" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                    <button type="submit">
                        <?= $todo['is_completed'] ? '未完了に戻す' : '完了' ?>
                    </button>
                </form>
            <!-- 編集ボタン追加 -->
                <form action="/edit" method="GET" style="display:inline;">
                   <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                   <button type="submit">編集</button>
                </form>
            <!-- 削除 -->
                <form action="/delete" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                    <button type="submit">削除</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
