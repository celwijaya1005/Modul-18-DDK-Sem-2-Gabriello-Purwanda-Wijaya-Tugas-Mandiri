<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin: 0; display: flex; min-height: 100vh; }
        .sidebar { width: 240px; background: #2c3e50; color: white; min-height: 100vh; flex-shrink: 0; }
        .sidebar h2 { text-align: center; padding: 20px 0 10px; font-size: 18px; margin: 0; }
        .sidebar .user-info { padding: 8px 15px 15px; background: #1a252f; text-align: center; font-size: 13px; }
        .sidebar a { display: block; padding: 12px 20px; color: #ccc; text-decoration: none; border-left: 3px solid transparent; }
        .sidebar a:hover { background: #34495e; color: white; }
        .sidebar a.active { background: #1abc9c; color: white; border-left: 3px solid #16a085; }
        .sidebar hr { border-color: #555; margin: 8px 15px; }
        .main { flex: 1; display: flex; flex-direction: column; min-height: 100vh; background: #f4f6f8; }
        .content { flex: 1; padding: 25px; }
        .footer { background: #dee2e6; padding: 12px; text-align: center; font-size: 13px; color: #555; }
    </style>
</head>
<body>