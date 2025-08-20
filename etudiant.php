<?php
include("./include/conn.php");
include("./include/head.php");
?>

<body>
    <?php
    //require "./include/header.php";
    ?>

    <div class="table-container">
        <div class="table-header">
            <h2>Liste des Étudiants</h2>
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                + Ajouter un étudiant
            </button>

            <!-- Modal pour ajouter un étudiant -->
            <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addStudentModalLabel">Ajouter un nouvel étudiant</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="addStudentForm" action="register.php" method="POST">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control" id="nom" name="nom" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="postnom" class="form-label">Postnom</label>
                                        <input type="text" class="form-control" id="postnom" name="postnom" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="age" class="form-label">Age</label>
                                    <input type="number" class="form-control" id="age" name="age" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>

        <div class="table-wrapper">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Postnom</th>
                        <th>Age</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $bd->query("SELECT * FROM tbl_etudiant");
                    $etudiants = $stmt->fetchAll();
                    foreach ($etudiants as $et) {
                    ?>
                        <tr>
                            <td><?php echo $et["nom"] ?></td>
                            <td><?php echo $et["postnom"] ?></td>
                            <td><?php 
                            if(empty($et["age"])){
                                echo "";
                            } else{
                                echo $et["age"]." ans";
                            }
                            ?> </td>
                            <td class="actions">
                                <button class="action-btn edit">✏️</button>
                                <button class="action-btn delete">🗑️</button>
                                <button class="action-btn view">👁️</button>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                    <!-- <tr>
                        <td>Mukeba</td>
                        <td>Jean</td>
                        <td>mukeba.jean@isig.com</td>
                        <td><span class="status active">Actif</span></td>
                        <td class="actions">
                            <button class="action-btn edit">✏️</button>
                            <button class="action-btn delete">🗑️</button>
                            <button class="action-btn view">👁️</button>
                        </td>
                    </tr> -->

                </tbody>
            </table>
        </div>
    </div>

    <style>
        .table-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding: 0 10px;
        }

        .table-header h2 {
            color: #2c3e50;
            font-size: 1.8rem;
            font-weight: 600;
            margin: 0;
        }

        .add-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .table-wrapper {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .modern-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .modern-table th {
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
        }

        .modern-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
        }

        .modern-table tbody tr:hover {
            background-color: #f8f9ff;
            transform: scale(1.01);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .modern-table td {
            padding: 18px 20px;
            color: #2c3e50;
            font-size: 14px;
            border: none;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status.active {
            background-color: #d4edda;
            color: #155724;
        }

        .status.inactive {
            background-color: #f8d7da;
            color: #721c24;
        }

        .actions {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .action-btn {
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action-btn.edit {
            background-color: #ffc107;
            color: #212529;
        }

        .action-btn.delete {
            background-color: #dc3545;
            color: white;
        }

        .action-btn.view {
            background-color: #17a2b8;
            color: white;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .action-btn.edit:hover {
            background-color: #e0a800;
        }

        .action-btn.delete:hover {
            background-color: #c82333;
        }

        .action-btn.view:hover {
            background-color: #138496;
        }

        @media (max-width: 768px) {
            .table-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .table-wrapper {
                overflow-x: auto;
            }

            .modern-table {
                min-width: 600px;
            }

            .actions {
                flex-direction: column;
                gap: 4px;
            }
        }
    </style>
</body>

</html>