<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Todo List</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* CSS Variables for Dynamic Theme */
    :root {
        --primary: #6366F1;
        --primary-glow: #818CF8;
        --primary-dark: #4F46E5;
        --surface: #1E293B;
        --text: #F1F5F9;
        --success: #10B981;
        --danger: #EF4444;

        /* Enhanced palette */
        --bg-main: #0F172A;
        --surface-hover: #334155;
        --text-muted: #94A3B8;
        --border: #334155;
        --accent-purple: #A78BFA;
        --accent-cyan: #22D3EE;
        --accent-pink: #F472B6;

        /* Gradients */
        --gradient-primary: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
        --gradient-success: linear-gradient(135deg, #667EEA 0%, #10B981 100%);
        --gradient-danger: linear-gradient(135deg, #F093FB 0%, #F5576C 100%);
        --gradient-dark: linear-gradient(135deg, #1E293B 0%, #0F172A 100%);
        --gradient-aurora: linear-gradient(45deg, #667EEA, #764BA2, #F093FB, #F5576C);

        /* Advanced transitions */
        --transition-smooth: 350ms cubic-bezier(0.23, 1, 0.32, 1);
        --transition-bounce: 500ms cubic-bezier(0.68, -0.55, 0.265, 1.55);
        --transition-elastic: 800ms cubic-bezier(0.68, -0.6, 0.32, 1.6);
    }

    /* Reset with smooth defaults */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Animated gradient background */
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: var(--bg-main);
        color: var(--text);
        line-height: 1.6;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow-x: hidden;
    }

    /* Animated background orbs */
    body::before,
    body::after {
        content: '';
        position: fixed;
        border-radius: 50%;
        filter: blur(100px);
        opacity: 0.15;
        animation: float 20s infinite ease-in-out;
        pointer-events: none;
        z-index: 0;
    }

    body::before {
        width: 600px;
        height: 600px;
        background: var(--gradient-primary);
        top: -200px;
        left: -200px;
        animation-delay: 0s;
    }

    body::after {
        width: 800px;
        height: 800px;
        background: var(--gradient-success);
        bottom: -300px;
        right: -300px;
        animation-delay: 10s;
    }

    @keyframes float {
        0%, 100% {
            transform: translate(0, 0) rotate(0deg) scale(1);
        }
        25% {
            transform: translate(100px, -100px) rotate(90deg) scale(1.1);
        }
        50% {
            transform: translate(-100px, 100px) rotate(180deg) scale(0.9);
        }
        75% {
            transform: translate(50px, 50px) rotate(270deg) scale(1.05);
        }
    }

    /* Glassmorphism Header */
    .header {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding: 1rem 0;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        animation: slideDown 0.5s ease-out;
    }

    @keyframes slideDown {
        from {
            transform: translateY(-100%);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .header-content {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Animated gradient text logo */
    .app-title {
        font-size: 1.75rem;
        font-weight: 800;
        background: linear-gradient(270deg, #667EEA, #764BA2, #F093FB, #667EEA);
        background-size: 300% 300%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: gradientShift 4s ease infinite;
        text-shadow: 0 0 40px rgba(99, 102, 241, 0.5);
        letter-spacing: -0.02em;
        position: relative;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Neon glow effect on hover */
    .app-title:hover {
        animation-duration: 1s;
        filter: drop-shadow(0 0 20px rgba(99, 102, 241, 0.8));
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .user-name {
        color: var(--text-muted);
        font-size: 0.875rem;
        font-weight: 500;
        letter-spacing: 0.025em;
    }

    /* Glassmorphism logout button */
    .logout-btn {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--text-muted);
        padding: 0.625rem 1.25rem;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        transition: all var(--transition-smooth);
        position: relative;
        overflow: hidden;
    }

    .logout-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .logout-btn:hover::before {
        width: 300px;
        height: 300px;
    }

    .logout-btn:hover {
        background: rgba(99, 102, 241, 0.1);
        border-color: var(--primary);
        color: var(--text);
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
    }

    /* Main Container */
    .container {
        max-width: 800px;
        margin: 2rem auto;
        padding: 0 1.5rem;
        flex: 1;
        width: 100%;
        position: relative;
        z-index: 1;
    }

    /* Neumorphic Task Input Section */
    .task-input-section {
        background: linear-gradient(145deg, #1a2332, #141b28);
        border-radius: 1.5rem;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow:
            20px 20px 60px #0d1117,
            -20px -20px 60px #212937,
            inset 1px 1px 2px rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.05);
        position: relative;
        overflow: hidden;
        animation: fadeInScale 0.5s ease-out;
    }

    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Animated border gradient */
    .task-input-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: 1.5rem;
        padding: 2px;
        background: linear-gradient(45deg, #667EEA, #764BA2, #F093FB, #667EEA);
        background-size: 300% 300%;
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: exclude;
        mask-composite: exclude;
        opacity: 0;
        transition: opacity 0.3s;
        animation: gradientRotate 3s linear infinite;
    }

    @keyframes gradientRotate {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
    }

    .task-input-section:hover::before {
        opacity: 0.5;
    }

    .input-group {
        display: flex;
        gap: 1rem;
        position: relative;
        z-index: 1;
    }

    /* Enhanced input field */
    .task-input {
        flex: 1;
        background: rgba(15, 23, 42, 0.8);
        border: 2px solid transparent;
        background-image: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)),
                          linear-gradient(90deg, #667EEA, #764BA2);
        background-origin: border-box;
        background-clip: padding-box, border-box;
        color: var(--text);
        padding: 1rem 1.5rem;
        border-radius: 1rem;
        font-size: 1rem;
        font-weight: 500;
        transition: all var(--transition-smooth);
        position: relative;
    }

    .task-input:focus {
        outline: none;
        background-image: linear-gradient(rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)),
                          linear-gradient(90deg, #F093FB, #F5576C);
        box-shadow: 0 0 30px rgba(99, 102, 241, 0.3),
                    inset 0 0 10px rgba(99, 102, 241, 0.1);
        transform: translateY(-2px);
    }

    .task-input::placeholder {
        color: var(--text-muted);
        transition: opacity 0.3s;
    }

    .task-input:focus::placeholder {
        opacity: 0.5;
    }

    /* Animated add button */
    .add-btn {
        background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
        border: none;
        color: white;
        padding: 1rem 2rem;
        border-radius: 1rem;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        position: relative;
        overflow: hidden;
        transition: all var(--transition-smooth);
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .add-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .add-btn:hover::before {
        left: 100%;
    }

    .add-btn:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
        background: linear-gradient(135deg, #764BA2 0%, #F093FB 100%);
    }

    .add-btn:active {
        transform: translateY(-1px) scale(0.98);
        box-shadow: 0 2px 10px rgba(99, 102, 241, 0.3);
    }

    .add-btn span:first-child {
        font-size: 1.5rem;
        transition: transform 0.3s;
    }

    .add-btn:hover span:first-child {
        transform: rotate(90deg);
    }

    /* Enhanced Controls Section */
    .controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
        z-index: 1;
    }

    /* Animated stats */
    .stats {
        display: flex;
        gap: 2rem;
    }

    .stat {
        font-size: 0.875rem;
        color: var(--text-muted);
        position: relative;
        padding-bottom: 0.25rem;
    }

    .stat::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--gradient-primary);
        transition: width 0.3s;
    }

    .stat:hover::after {
        width: 100%;
    }

    .stat-value {
        color: var(--primary);
        font-weight: 700;
        font-size: 1rem;
        text-shadow: 0 0 10px rgba(99, 102, 241, 0.5);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.8;
        }
    }

    /* Clear button with danger animation */
    .clear-btn {
        background: transparent;
        border: 2px solid var(--danger);
        color: var(--danger);
        padding: 0.625rem 1.25rem;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: all var(--transition-smooth);
    }

    .clear-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 100%;
        background: var(--danger);
        transform: translate(-50%, -50%);
        transition: width 0.3s;
        z-index: -1;
    }

    .clear-btn:hover::before {
        width: 100%;
    }

    .clear-btn:hover {
        color: white;
        transform: scale(1.05);
        box-shadow: 0 5px 20px rgba(239, 68, 68, 0.4);
    }

    .clear-btn:disabled {
        opacity: 0.3;
        cursor: not-allowed;
        filter: grayscale(1);
    }

    /* Glassmorphism Tasks Container */
    .tasks-container {
        background: rgba(30, 41, 59, 0.4);
        backdrop-filter: blur(20px);
        border-radius: 1.5rem;
        padding: 2rem;
        min-height: 300px;
        box-shadow:
            0 8px 32px rgba(0, 0, 0, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.05);
        position: relative;
        overflow: hidden;
        animation: fadeInScale 0.5s ease-out 0.2s both;
    }

    /* Empty state with animation */
    .empty-state {
        text-align: center;
        padding: 4rem;
        color: var(--text-muted);
        animation: fadeIn 0.5s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-20px);
        }
    }

    .tasks-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* Enhanced Task Item */
    .task-item {
        background: linear-gradient(145deg, rgba(15, 23, 42, 0.9), rgba(30, 41, 59, 0.9));
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 1rem;
        padding: 1.25rem;
        position: relative;
        overflow: hidden;
        transition: all var(--transition-smooth);
        animation: taskSlideIn 0.5s ease-out;
    }

    @keyframes taskSlideIn {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .task-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.1), transparent);
        transition: left 0.5s;
    }

    .task-item:hover::before {
        left: 100%;
    }

    .task-item:hover {
        transform: translateX(5px);
        border-color: rgba(99, 102, 241, 0.3);
        box-shadow:
            0 8px 25px rgba(99, 102, 241, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
        background: linear-gradient(145deg, rgba(15, 23, 42, 0.95), rgba(30, 41, 59, 0.95));
    }

    .task-item.completed {
        opacity: 0.6;
        background: linear-gradient(145deg, rgba(15, 23, 42, 0.5), rgba(30, 41, 59, 0.5));
    }

    .task-header {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    /* Custom animated checkbox */
    .task-checkbox {
        appearance: none;
        width: 1.75rem;
        height: 1.75rem;
        border: 2px solid rgba(99, 102, 241, 0.5);
        border-radius: 0.5rem;
        cursor: pointer;
        position: relative;
        transition: all var(--transition-smooth);
        background: rgba(15, 23, 42, 0.5);
    }

    .task-checkbox:hover {
        border-color: var(--primary);
        transform: scale(1.1);
        box-shadow: 0 0 15px rgba(99, 102, 241, 0.4);
    }

    .task-checkbox:checked {
        background: linear-gradient(135deg, #10B981, #34D399);
        border-color: var(--success);
        animation: checkBounce 0.6s ease;
    }

    @keyframes checkBounce {
        0% { transform: scale(1); }
        30% { transform: scale(0.9); }
        60% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }

    .task-checkbox:checked::after {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-weight: bold;
        font-size: 1rem;
        animation: checkAppear 0.3s ease;
    }

    @keyframes checkAppear {
        from {
            opacity: 0;
            transform: translate(-50%, -50%) scale(0);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }
    }

    .task-content {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .task-title {
        flex: 1;
        color: var(--text);
        font-size: 1rem;
        font-weight: 500;
        transition: all var(--transition-smooth);
        cursor: text;
        padding: 0.375rem 0.75rem;
        border-radius: 0.5rem;
        position: relative;
    }

    .task-title:hover {
        background: rgba(99, 102, 241, 0.1);
        color: var(--text);
    }

    .task-title.completed {
        text-decoration: line-through;
        color: var(--text-muted);
        position: relative;
    }

    .task-title.completed::after {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        width: 100%;
        height: 2px;
        background: var(--success);
        animation: strikethrough 0.3s ease;
    }

    @keyframes strikethrough {
        from {
            width: 0;
        }
        to {
            width: 100%;
        }
    }

    .task-title.editing {
        background: rgba(99, 102, 241, 0.1);
        border: 2px solid var(--primary);
        padding: 0.375rem 1rem;
        outline: none;
        box-shadow: 0 0 20px rgba(99, 102, 241, 0.3);
    }

    /* Floating action buttons */
    .task-actions {
        display: flex;
        gap: 0.5rem;
        opacity: 0;
        transform: translateX(10px);
        transition: all var(--transition-smooth);
    }

    .task-item:hover .task-actions {
        opacity: 1;
        transform: translateX(0);
    }

    .btn-icon {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--text-muted);
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 0.625rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all var(--transition-smooth);
        font-size: 1.25rem;
        position: relative;
        overflow: hidden;
    }

    .btn-icon::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: all 0.3s;
    }

    .btn-icon:hover {
        transform: translateY(-3px) scale(1.1);
        color: var(--text);
    }

    .btn-icon:hover::before {
        width: 100%;
        height: 100%;
    }

    .btn-icon.delete:hover {
        background: var(--danger);
        border-color: var(--danger);
        color: white;
        box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4);
        animation: shake 0.3s ease;
    }

    @keyframes shake {
        0%, 100% { transform: translateY(-3px) scale(1.1) rotate(0); }
        25% { transform: translateY(-3px) scale(1.1) rotate(-5deg); }
        75% { transform: translateY(-3px) scale(1.1) rotate(5deg); }
    }

    .btn-icon.expand {
        transition: all var(--transition-smooth);
    }

    .btn-icon.expand.expanded {
        transform: rotate(90deg);
        color: var(--primary);
    }

    /* Enhanced Subtasks Section */
    .subtasks-section {
        margin-top: 1rem;
        padding-left: 2.5rem;
        max-height: 0;
        overflow: hidden;
        opacity: 0;
        transition: all var(--transition-smooth);
    }

    .subtasks-section.expanded {
        max-height: 1000px;
        opacity: 1;
        animation: expandSection 0.5s ease;
    }

    @keyframes expandSection {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .subtask-input-group {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
        opacity: 0;
        animation: fadeInUp 0.5s ease 0.1s forwards;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
        from {
            opacity: 0;
            transform: translateY(10px);
        }
    }

    .subtask-input {
        flex: 1;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(99, 102, 241, 0.3);
        color: var(--text);
        padding: 0.625rem 1rem;
        border-radius: 0.625rem;
        font-size: 0.875rem;
        transition: all var(--transition-smooth);
    }

    .subtask-input:focus {
        outline: none;
        border-color: var(--primary);
        background: rgba(15, 23, 42, 0.8);
        box-shadow: 0 0 15px rgba(99, 102, 241, 0.2);
    }

    .add-subtask-btn {
        background: linear-gradient(135deg, var(--primary), var(--primary-glow));
        border: none;
        color: white;
        padding: 0.625rem 1.25rem;
        border-radius: 0.625rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all var(--transition-smooth);
        box-shadow: 0 2px 10px rgba(99, 102, 241, 0.3);
    }

    .add-subtask-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
        background: linear-gradient(135deg, var(--primary-glow), var(--accent-purple));
    }

    .subtasks-list {
        display: flex;
        flex-direction: column;
        gap: 0.625rem;
    }

    /* Glassmorphism subtask items */
    .subtask-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        background: rgba(99, 102, 241, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.1);
        border-radius: 0.625rem;
        transition: all var(--transition-smooth);
        animation: subtaskSlideIn 0.3s ease;
    }

    @keyframes subtaskSlideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .subtask-item:hover {
        background: rgba(99, 102, 241, 0.1);
        border-color: rgba(99, 102, 241, 0.3);
        transform: translateX(5px);
        box-shadow: 0 3px 10px rgba(99, 102, 241, 0.2);
    }

    .subtask-checkbox {
        appearance: none;
        width: 1.25rem;
        height: 1.25rem;
        border: 2px solid rgba(99, 102, 241, 0.4);
        border-radius: 0.375rem;
        cursor: pointer;
        transition: all var(--transition-smooth);
        background: rgba(15, 23, 42, 0.3);
        position: relative;
    }

    .subtask-checkbox:hover {
        border-color: var(--primary);
        transform: scale(1.15);
        box-shadow: 0 0 10px rgba(99, 102, 241, 0.3);
    }

    .subtask-checkbox:checked {
        background: linear-gradient(135deg, var(--success), #34

    .subtask-checkbox:checked {
       background: linear-gradient(135deg, var(--success), #34D399);
       border-color: var(--success);
       animation: subtaskCheck 0.4s ease;
   }

   @keyframes subtaskCheck {
       0% { transform: scale(1) rotate(0); }
       50% { transform: scale(0.8) rotate(180deg); }
       100% { transform: scale(1) rotate(360deg); }
   }

   .subtask-checkbox:checked::after {
       content: '✓';
       position: absolute;
       top: 50%;
       left: 50%;
       transform: translate(-50%, -50%);
       color: white;
       font-size: 0.75rem;
       font-weight: bold;
       animation: checkPop 0.3s ease;
   }

   @keyframes checkPop {
       0% {
           transform: translate(-50%, -50%) scale(0) rotate(-180deg);
           opacity: 0;
       }
       50% {
           transform: translate(-50%, -50%) scale(1.2) rotate(10deg);
       }
       100% {
           transform: translate(-50%, -50%) scale(1) rotate(0);
           opacity: 1;
       }
   }

  .subtask-title {
    flex: 1;
    font-size: 0.875rem;
    color: var(--text);
    font-weight: 500;
    transition: all var(--transition-smooth);
    position: relative;
}

.subtask-title.completed {
    text-decoration: line-through;
    color: var(--text-muted);
    opacity: 0.7;
}

/* Optional: Add an animated strikethrough effect */
.subtask-title.completed::after {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    width: 100%;
    height: 1px;
    background: var(--text-muted);
    animation: strikethrough 0.3s ease forwards;
}


@keyframes strikethrough {
    from {
        width: 0;
    }
    to {
        width: 100%;
    }
}
   .subtask-delete {
       opacity: 0.8;
       transition: all var(--transition-smooth);
   }

   .subtask-delete:hover {
       opacity: 1;
       animation: wiggle 0.3s ease;
   }

   @keyframes wiggle {
       0%, 100% { transform: rotate(0); }
       25% { transform: rotate(-10deg); }
       75% { transform: rotate(10deg); }
   }

   /* Advanced Toast Notifications */
   .toast-container {
       position: fixed;
       bottom: 2rem;
       right: 2rem;
       z-index: 2000;
       pointer-events: none;
   }

   .toast {
       background: rgba(30, 41, 59, 0.95);
       backdrop-filter: blur(20px) saturate(180%);
       border: 1px solid rgba(255, 255, 255, 0.1);
       color: var(--text);
       padding: 1.25rem 1.75rem;
       border-radius: 1rem;
       margin-bottom: 1rem;
       min-width: 280px;
       max-width: 400px;
       box-shadow:
           0 20px 40px rgba(0, 0, 0, 0.4),
           inset 0 1px 0 rgba(255, 255, 255, 0.1);
       position: relative;
       overflow: hidden;
       animation: toastSlideIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
       pointer-events: all;
   }

   @keyframes toastSlideIn {
       from {
           opacity: 0;
           transform: translateX(100%) scale(0.8);
       }
       to {
           opacity: 1;
           transform: translateX(0) scale(1);
       }
   }

   .toast::before {
       content: '';
       position: absolute;
       top: 0;
       left: 0;
       height: 100%;
       width: 4px;
       background: linear-gradient(to bottom, var(--primary), var(--primary-glow));
   }

   .toast.success::before {
       background-color: linear-gradient(to bottom, var(--success), #34D399);
   }

   .toast.error::before {
       background-color: linear-gradient(to bottom, var(--danger), #F87171);
   }

   .toast.success {
       border-color: rgba(16, 185, 129, 0.3);
       background-color: linear-gradient(135deg,
           rgba(16, 185, 129, 0.1),
           rgba(30, 41, 59, 0.95));
   }

   .toast.error {
       border-color: rgba(239, 68, 68, 0.3);
       background-color: linear-gradient(135deg,
           rgba(239, 68, 68, 0.1),
           rgba(30, 41, 59, 0.95));
       animation: toastSlideIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55),
                 errorShake 0.5s ease 0.5s;
   }

   @keyframes errorShake {
       0%, 100% { transform: translateX(0); }
       10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
       20%, 40%, 60%, 80% { transform: translateX(5px); }
   }

   /* Loading Spinner with gradient */
   .spinner {
       display: inline-block;
       width: 1.25rem;
       height: 1.25rem;
       border: 3px solid rgba(99, 102, 241, 0.1);
       border-top: 3px solid transparent;
       border-radius: 50%;
       background : linear-gradient(to right, var(--primary), var(--accent-purple));
       -webkit-mask: radial-gradient(circle, transparent 40%, black 41%);
       mask: radial-gradient(circle, transparent 40%, black 41%);
       animation: spinGradient 0.8s linear infinite;
   }

   @keyframes spinGradient {
       to {
           transform: rotate(360deg);
       }
   }

   /* Particle effects on success */
   @keyframes particleFade {
       0% {
           opacity: 1;
           transform: translate(0, 0) scale(1);
       }
       100% {
           opacity: 0;
           transform: translate(var(--x), var(--y)) scale(0);
       }
   }

   .particle {
       position: fixed;
       pointer-events: none;
       width: 8px;
       height: 8px;
       border-radius: 50%;
       background: var(--primary);
       animation: particleFade 1s ease-out forwards;
   }

   /* Responsive with smooth transitions */
   @media (max-width: 640px) {
       .header-content {
           padding: 0 1rem;
       }

       .app-title {
           font-size: 1.5rem;
       }

       .container {
           padding: 0 1rem;
           margin: 1rem auto;
       }

       .input-group {
           flex-direction: column;
           gap: 0.75rem;
       }

       .add-btn {
           width: 100%;
           justify-content: center;
           padding: 1.125rem;
       }

       .controls {
           flex-direction: column;
           gap: 1rem;
           align-items: stretch;
       }

       .stats {
           justify-content: center;
           background: rgba(15, 23, 42, 0.5);
           padding: 1rem;
           border-radius: 0.75rem;
       }

       .task-actions {
           opacity: 1;
           transform: translateX(0);
       }

       .toast-container {
           left: 1rem;
           right: 1rem;
           bottom: 1rem;
       }

       .toast {
           width: calc(100% - 2rem);
           margin-left: auto;
           margin-right: auto;
       }

       /* Mobile-specific hover states */
       .task-item {
           -webkit-tap-highlight-color: transparent;
       }

       .task-item:active {
           transform: scale(0.98);
       }
   }

   /* Advanced focus states for accessibility */
   button:focus-visible,
   input:focus-visible,
   .task-checkbox:focus-visible,
   .subtask-checkbox:focus-visible {
       outline: 2px solid var(--primary);
       outline-offset: 3px;
       box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
   }

   /* Print styles with elegance */
   @media print {
       body {
           background: white;
           color: black;
       }

       .header {
           background: white;
           border-bottom: 2px solid #000;
           position: static;
       }

       .app-title {
           background: none;
           -webkit-text-fill-color: black;
           color: black;
       }

       .task-input-section,
       .controls,
       .task-actions,
       .subtask-input-group,
       .logout-btn {
           display: none;
       }

       .tasks-container {
           background: white;
           box-shadow: none;
           border: 1px solid #ccc;
       }

       .task-item {
           border: 1px solid #ddd;
           page-break-inside: avoid;
           background: white;
       }

       .task-title {
           color: black;
       }

       .task-checkbox:checked::after {
           color: black;
       }
   }

   /* Custom scrollbar */
   ::-webkit-scrollbar {
       width: 10px;
       height: 10px;
   }

   ::-webkit-scrollbar-track {
       background: rgba(15, 23, 42, 0.5);
       border-radius: 10px;
   }

   ::-webkit-scrollbar-thumb {
       background: linear-gradient(to bottom, var(--primary), var(--primary-glow));
       border-radius: 10px;
       border: 2px solid rgba(15, 23, 42, 0.5);
   }

   ::-webkit-scrollbar-thumb:hover {
       background: linear-gradient(to bottom, var(--primary-glow), var(--accent-purple));
   }

   /* Selection styling */
   ::selection {
       background: rgba(99, 102, 241, 0.3);
       color: var(--text);
   }

   ::-moz-selection {
       background: rgba(99, 102, 241, 0.3);
       color: var(--text);
   }

   /* Performance optimizations */
   .task-item,
   .subtask-item,
   .btn-icon,
   .task-checkbox,
   .subtask-checkbox {
       will-change: transform;
   }

   /* Reduced motion support */
   @media (prefers-reduced-motion: reduce) {
       *,
       *::before,
       *::after {
           animation-duration: 0.01ms !important;
           animation-iteration-count: 1 !important;
           transition-duration: 0.01ms !important;
           scroll-behavior: auto !important;
       }
   }

   /* Dark mode enhancements */
   @media (prefers-color-scheme: dark) {
       :root {
           --bg-main: #000000;
           --surface: #0F172A;
       }
   }

   /* High contrast mode support */
   @media (prefers-contrast: high) {
       .task-item,
       .subtask-item {
           border-width: 2px;
       }

       .task-checkbox,
       .subtask-checkbox {
           border-width: 3px;
       }
   }

   /* Loading state animations */
   .loading {
       position: relative;
       pointer-events: none;
       opacity: 0.6;
   }

   .loading::after {
       content: '';
       position: absolute;
       top: 50%;
       left: 50%;
       width: 30px;
       height: 30px;
       border: 3px solid rgba(99, 102, 241, 0.2);
       border-top-color: var(--primary);
       border-radius: 50%;
       animation: spin 1s linear infinite;
       transform: translate(-50%, -50%);
   }

   /* Skeleton loading animation */
   @keyframes skeleton {
       0% {
           background-position: -200% 0;
       }
       100% {
           background-position: 200% 0;
       }
   }

   .skeleton {
       background: linear-gradient(
           90deg,
           rgba(99, 102, 241, 0.05) 0%,
           rgba(99, 102, 241, 0.1) 50%,
           rgba(99, 102, 241, 0.05) 100%
       );
       background-size: 200% 100%;
       animation: skeleton 2s ease-in-out infinite;
   }

   /* Glow effects */
   @keyframes glow {
       0% {
           box-shadow: 0 0 5px rgba(99, 102, 241, 0.5);
       }
       50% {
           box-shadow: 0 0 20px rgba(99, 102, 241, 0.8),
                       0 0 40px rgba(99, 102, 241, 0.4);
       }
       100% {
           box-shadow: 0 0 5px rgba(99, 102, 241, 0.5);
       }
   }

   .glow-on-hover:hover {
       animation: glow 2s ease-in-out infinite;
   }

   /* Matrix rain effect (optional - can be toggled) */
   .matrix-bg {
       position: fixed;
       top: 0;
       left: 0;
       width: 100%;
       height: 100%;
       pointer-events: none;
       opacity: 0.03;
       z-index: 0;
       background-image: repeating-linear-gradient(
           0deg,
           transparent,
           transparent 2px,
           rgba(99, 102, 241, 0.1) 2px,
           rgba(99, 102, 241, 0.1) 4px
       );
       animation: matrixRain 20s linear infinite;
   }

   @keyframes matrixRain {
       0% {
           transform: translateY(0);
       }
       100% {
           transform: translateY(100%);
       }
   }
</style>


</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <h1 class="app-title">✓ Todo List</h1>
            <div class="user-info">
                <span class="user-name">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="container">
        <!-- Task Input Section -->
        <section class="task-input-section">
            <div class="input-group">
                <input type="text"
                       id="taskInput"
                       class="task-input"
                       placeholder="What needs to be done today?"
                       aria-label="New task">
                <button id="addTaskBtn" class="add-btn">
                    <span>+</span>
                    <span>Add Task</span>
                </button>
            </div>
            <div class="controls">
                <div class="stats">
                    <div class="stat">
                        <span>Total: </span>
                        <span class="stat-value" id="totalTasks">0</span>
                    </div>
                    <div class="stat">
                        <span>Active: </span>
                        <span class="stat-value" id="activeTasks">0</span>
                    </div>
                    <div class="stat">
                        <span>Completed: </span>
                        <span class="stat-value" id="completedTasks">0</span>
                    </div>
                </div>
                <button id="clearCompletedBtn" class="clear-btn" disabled>
                    Clear Completed
                </button>
            </div>
        </section>

        <!-- Tasks Container -->
        <section class="tasks-container">
            <div id="emptyState" class="empty-state">
                <div class="empty-icon">📝</div>
                <p>No tasks yet. Add one above to get started!</p>
            </div>
            <div id="tasksList" class="tasks-list" style="display: none;"></div>
        </section>
    </main>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
            crossorigin="anonymous"></script>

    <script>
    // Application state
    let tasks = [];

    // CSRF token setup for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    });

    // Initialize application
    $(document).ready(function() {
        loadTasks();
        bindEvents();
    });

    // Bind event handlers
    function bindEvents() {
        // Add task
        $('#addTaskBtn').on('click', addTask);
        $('#taskInput').on('keypress', function(e) {
            if (e.which === 13) {
                addTask();
            }
        });

        // Clear completed tasks
        $('#clearCompletedBtn').on('click', clearCompleted);

        // Delegate events for dynamic elements
        $(document).on('change', '.task-checkbox', toggleTask);
        $(document).on('change', '.subtask-checkbox', toggleSubtask);
        $(document).on('click', '.btn-icon.delete', deleteTask);
        $(document).on('click', '.btn-icon.expand', toggleSubtasks);
        $(document).on('click', '.add-subtask-btn', addSubtask);
        $(document).on('keypress', '.subtask-input', function(e) {
            if (e.which === 13) {
                const taskId = $(this).data('task-id');
                addSubtask.call($(`#add-subtask-${taskId}`)[0]);
            }
        });
        $(document).on('click', '.subtask-delete', deleteSubtask);

        // Edit task title
        $(document).on('dblclick', '.task-title', editTaskTitle);
        $(document).on('blur', '.task-title.editing', saveTaskTitle);
        $(document).on('keypress', '.task-title.editing', function(e) {
            if (e.which === 13) {
                $(this).blur();
            }
        });
    }

    // Load tasks from server
    function loadTasks() {
        $.ajax({
            url: '/api/tasks',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    tasks = response.data;
                    renderTasks();
                    updateStats();
                }
            },
            error: function(xhr) {
                showToast('Failed to load tasks', 'error');
                console.error('Load error:', xhr);
            }
        });
    }

    // Render tasks to DOM
    function renderTasks() {
        const $tasksList = $('#tasksList');
        const $emptyState = $('#emptyState');

        if (tasks.length === 0) {
            $tasksList.hide();
            $emptyState.show();
            return;
        }

        $emptyState.hide();
        $tasksList.show().empty();

        tasks.forEach(task => {
            const taskHtml = createTaskElement(task);
            $tasksList.append(taskHtml);
        });
    }

    // Create task HTML element
    function createTaskElement(task) {
        const subtasksHtml = task.subtasks.map(subtask => `
            <div class="subtask-item" data-subtask-id="${subtask.id}">
                <input type="checkbox"
                       class="subtask-checkbox"
                       data-subtask-id="${subtask.id}"
                       ${subtask.completed ? 'checked' : ''}>
                <span class="subtask-title ${subtask.completed ? 'completed' : ''}">${escapeHtml(subtask.title)}</span>
                <button class="btn-icon delete subtask-delete" data-subtask-id="${subtask.id}">×</button>
            </div>
        `).join('');

        return `
            <div class="task-item ${task.completed ? 'completed' : ''}" data-task-id="${task.id}">
                <div class="task-header">
                    <input type="checkbox"
                           class="task-checkbox"
                           data-task-id="${task.id}"
                           ${task.completed ? 'checked' : ''}>
                    <div class="task-content">
                        <span class="task-title ${task.completed ? 'completed' : ''}"
                              data-task-id="${task.id}">${escapeHtml(task.title)}</span>
                    </div>
                    <div class="task-actions">
                        <button class="btn-icon expand ${task.subtasks.length > 0 || !task.completed ? '' : 'hidden'}"
                                data-task-id="${task.id}">▶</button>
                        <button class="btn-icon delete" data-task-id="${task.id}">×</button>
                    </div>
                </div>
                <div class="subtasks-section" data-task-id="${task.id}">
                    <div class="subtask-input-group">
                        <input type="text"
                               class="subtask-input"
                               placeholder="Add subtask..."
                               data-task-id="${task.id}">
                        <button class="add-subtask-btn"
                                id="add-subtask-${task.id}"
                                data-task-id="${task.id}">Add</button>
                    </div>
                    <div class="subtasks-list">
                        ${subtasksHtml}
                    </div>
                </div>
            </div>
        `;
    }

    // Add new task
    function addTask() {
        const title = $('#taskInput').val().trim();

        if (!title) {
            showToast('Please enter a task title', 'error');
            return;
        }

        $.ajax({
            url: '/api/tasks',
            method: 'POST',
            data: JSON.stringify({ title: title }),
            success: function(response) {
                if (response.success) {
                    tasks.unshift(response.data);
                    renderTasks();
                    updateStats();
                    $('#taskInput').val('');
                    showToast('Task added successfully', 'success');
                }
            },
            error: function(xhr) {
                const error = xhr.responseJSON?.message || 'Failed to add task';
                showToast(error, 'error');
            }
        });
    }

    // Toggle task completion
    function toggleTask() {
        const taskId = $(this).data('task-id');

        $.ajax({
            url: `/api/tasks/${taskId}/toggle`,
            method: 'PATCH',
            success: function(response) {
                if (response.success) {
                    const taskIndex = tasks.findIndex(t => t.id === taskId);
                    if (taskIndex !== -1) {
                        tasks[taskIndex] = response.data;
                        renderTasks();
                        updateStats();
                    }
                }
            },
            error: function(xhr) {
                showToast('Failed to update task', 'error');
                loadTasks(); // Reload to sync state
            }
        });
    }

    // Edit task title
    function editTaskTitle() {
        const $title = $(this);
        const currentTitle = $title.text();

        $title.attr('contenteditable', true)
              .addClass('editing')
              .focus();

        // Select all text
        const range = document.createRange();
        const selection = window.getSelection();
        range.selectNodeContents($title[0]);
        selection.removeAllRanges();
        selection.addRange(range);
    }

    // Save edited task title
    function saveTaskTitle() {
        const $title = $(this);
        const taskId = $title.data('task-id');
        const newTitle = $title.text().trim();

        $title.attr('contenteditable', false)
              .removeClass('editing');

        if (!newTitle) {
            loadTasks(); // Reload to restore original
            showToast('Task title cannot be empty', 'error');
            return;
        }

        $.ajax({
            url: `/api/tasks/${taskId}`,
            method: 'PUT',
            data: JSON.stringify({ title: newTitle }),
            success: function(response) {
                if (response.success) {
                    const taskIndex = tasks.findIndex(t => t.id === taskId);
                    if (taskIndex !== -1) {
                        tasks[taskIndex].title = newTitle;
                    }
                    showToast('Task updated', 'success');
                }
            },
            error: function(xhr) {
                showToast('Failed to update task', 'error');
                loadTasks();
            }
        });
    }

    // Delete task
    function deleteTask() {
        const taskId = $(this).data('task-id');

        if (!confirm('Are you sure you want to delete this task?')) {
            return;
        }

        $.ajax({
            url: `/api/tasks/${taskId}`,
            method: 'DELETE',
            success: function(response) {
                if (response.success) {
                    tasks = tasks.filter(t => t.id !== taskId);
                    renderTasks();
                    updateStats();
                    showToast('Task deleted', 'success');
                }
            },
            error: function(xhr) {
                showToast('Failed to delete task', 'error');
            }
        });
    }

    // Clear completed tasks
    function clearCompleted() {
        if (!confirm('Clear all completed tasks?')) {
            return;
        }

        $.ajax({
            url: '/api/tasks/clear/completed',
            method: 'DELETE',
            success: function(response) {
                if (response.success) {
                    tasks = tasks.filter(t => !t.completed);
                    renderTasks();
                    updateStats();
                    showToast(response.message, 'success');
                }
            },
            error: function(xhr) {
                showToast('Failed to clear completed tasks', 'error');
            }
        });
    }

    // Toggle subtasks visibility
    function toggleSubtasks() {
        const taskId = $(this).data('task-id');
        const $subtasksSection = $(`.subtasks-section[data-task-id="${taskId}"]`);
        const $expandBtn = $(this);

        $subtasksSection.toggleClass('expanded');
        $expandBtn.toggleClass('expanded');
    }

    // Add subtask
    function addSubtask() {
        const taskId = $(this).data('task-id');
        const $input = $(`.subtask-input[data-task-id="${taskId}"]`);
        const title = $input.val().trim();

        if (!title) {
            showToast('Please enter a subtask title', 'error');
            return;
        }

        $.ajax({
            url: '/api/subtasks',
            method: 'POST',
            data: JSON.stringify({
                task_id: taskId,
                title: title
            }),
            success: function(response) {
                if (response.success) {
                    const taskIndex = tasks.findIndex(t => t.id === taskId);
                    if (taskIndex !== -1) {
                        tasks[taskIndex].subtasks.push(response.data);
                        renderTasks();

                        // Keep subtasks expanded
                        $(`.subtasks-section[data-task-id="${taskId}"]`).addClass('expanded');
                        $(`.btn-icon.expand[data-task-id="${taskId}"]`).addClass('expanded');
                    }
                    showToast('Subtask added', 'success');
                }
            },
            error: function(xhr) {
                showToast('Failed to add subtask', 'error');
            }
        });
    }

    // Toggle subtask completion
   // Toggle subtask completion
function toggleSubtask() {
    const subtaskId = $(this).data('subtask-id');
    const $checkbox = $(this);
    const $subtaskTitle = $(this).siblings('.subtask-title');

    // Optimistically update UI
    const isChecked = $checkbox.prop('checked');
    if (isChecked) {
        $subtaskTitle.addClass('completed');
    } else {
        $subtaskTitle.removeClass('completed');
    }

    $.ajax({
        url: `/api/subtasks/${subtaskId}/toggle`,
        method: 'PATCH',
        success: function(response) {
            if (response.success) {
                // Find and update the subtask in our local state
                tasks.forEach(task => {
                    const subtaskIndex = task.subtasks.findIndex(s => s.id === subtaskId);
                    if (subtaskIndex !== -1) {
                        task.subtasks[subtaskIndex] = response.data;
                    }
                });
                // Only re-render if needed
                // renderTasks(); // Comment this out to keep the optimistic update
            }
        },
        error: function(xhr) {
            // Revert the optimistic update on error
            $checkbox.prop('checked', !isChecked);
            if (isChecked) {
                $subtaskTitle.removeClass('completed');
            } else {
                $subtaskTitle.addClass('completed');
            }
            showToast('Failed to update subtask', 'error');
            loadTasks();
        }
    });
}

    // Delete subtask
    function deleteSubtask() {
        const subtaskId = $(this).data('subtask-id');

        $.ajax({
            url: `/api/subtasks/${subtaskId}`,
            method: 'DELETE',
            success: function(response) {
                if (response.success) {
                    // Remove subtask from local state
                    tasks.forEach(task => {
                        task.subtasks = task.subtasks.filter(s => s.id !== subtaskId);
                    });
                    renderTasks();
                    showToast('Subtask deleted', 'success');
                }
            },
            error: function(xhr) {
                showToast('Failed to delete subtask', 'error');
            }
        });
    }

    // Update statistics
    function updateStats() {
        const total = tasks.length;
        const completed = tasks.filter(t => t.completed).length;
        const active = total - completed;

        $('#totalTasks').text(total);
        $('#activeTasks').text(active);
        $('#completedTasks').text(completed);

        // Enable/disable clear button
        $('#clearCompletedBtn').prop('disabled', completed === 0);
    }

    // Show toast notification
    function showToast(message, type = 'info') {
        const $toast = $(`<div class="toast ${type}">${message}</div>`);
        $('#toastContainer').append($toast);

        // Auto-remove after 3 seconds
        setTimeout(() => {
            $toast.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }

    // Escape HTML to prevent XSS
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }
</script>

</body>
</html>
