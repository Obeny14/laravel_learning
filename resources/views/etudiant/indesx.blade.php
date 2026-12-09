
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des étudiants</title>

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

        <h1>Liste des étudiants</h1>

        <a href="/etudiants/create" class="btn">
            Ajouter un étudiant
        </a>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Date de naissance</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>Mensah</td>
                    <td>Koffi</td>
                    <td>koffi@gmail.com</td>
                    <td>90123456</td>
                    <td>12/05/2002</td>
                    <td>
                        <a href="/etudiants/1/edit" class="edit">
                            Modifier
                        </a>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Agbeko</td>
                    <td>Jean</td>
                    <td>jean@gmail.com</td>
                    <td>92123456</td>
                    <td>20/08/2003</td>
                    <td>
                        <a href="/etudiants/2/edit" class="edit">
                            Modifier
                        </a>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</body>
</html>
