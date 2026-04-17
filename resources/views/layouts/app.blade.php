<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des tâches</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        background: #f4f6f9;
        font-family: Arial, sans-serif;
    }

    .container {
        margin-top: 40px;
    }

    /* Card */
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: white;
        border-radius: 15px 15px 0 0;
        padding: 15px;
    }

    /* Table */
    .table thead {
        background-color: #4e73df;
        color: white;
    }

    .table tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Buttons */
    .btn {
        border-radius: 10px;
        padding: 8px 15px;
        font-weight: 500;
    }

    .btn-primary {
        background: #4e73df;
        border: none;
    }

    .btn-primary:hover {
        background: #2e59d9;
    }

    .btn-success {
        background: #1cc88a;
        border: none;
    }

    .btn-success:hover {
        background: #17a673;
    }

    .btn-secondary {
        background: #858796;
        border: none;
    }

    .btn-secondary:hover {
        background: #6c757d;
    }

    h2, h4 {
        font-weight: bold;
    }
    </style>
</head>
<body>

<div class="container">
    @yield('content')
</div>

</body>
</html>
