
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des formations</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #333;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        .edit {
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Liste des formations</h1>

        <a href="/formation/create" class="btn">
            Ajouter une formation
        </a>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>Laravel</td>
                    <td>
                        <a href="/formation/1/edit" class="edit">
                            Modifier
                        </a>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Flutter</td>
                    <td>
                        <a href="/formation/2/edit" class="edit">
                            Modifier
                        </a>
                    </td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Python</td>
                    <td>
                        <a href="/formation/3/edit" class="edit">
                            Modifier
                        </a>
                    </td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Communication</td>
                    <td>
                        <a href="/formation/4/edit" class="edit">
                            Modifier
                        </a>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</body>
</html>
