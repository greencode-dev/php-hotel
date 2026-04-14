<?php

    $hotels = [

        [
            'name' => 'Hotel Belvedere',
            'description' => 'Hotel Belvedere Descrizione',
            'parking' => true,
            'vote' => 4,
            'distance_to_center' => 10.4
        ],
        [
            'name' => 'Hotel Futuro',
            'description' => 'Hotel Futuro Descrizione',
            'parking' => true,
            'vote' => 2,
            'distance_to_center' => 2
        ],
        [
            'name' => 'Hotel Rivamare',
            'description' => 'Hotel Rivamare Descrizione',
            'parking' => false,
            'vote' => 1,
            'distance_to_center' => 1
        ],
        [
            'name' => 'Hotel Bellavista',
            'description' => 'Hotel Bellavista Descrizione',
            'parking' => false,
            'vote' => 5,
            'distance_to_center' => 5.5
        ],
        [
            'name' => 'Hotel Milano',
            'description' => 'Hotel Milano Descrizione',
            'parking' => true,
            'vote' => 2,
            'distance_to_center' => 50
        ],

    ];

    $parking_requested = false;

    if (isset($_GET['parking']) && $_GET['parking'] == 'on') {
        $parking_requested = true;
    }

    $vote_requested = 0;

    if (isset($_GET['vote_requested']) && is_numeric($_GET['vote_requested']) && $_GET['vote_requested'] >= 0 && $_GET['vote_requested'] <= 5) {
        $vote_requested = (int)$_GET['vote_requested'];
    }    
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Hotels</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">
    <div class="container py-5">

        <h1 class="display-5 fw-bold mb-4 text-primary">Hotel</h1>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3 text-secondary">Filtra Ricerca</h5>
                <form action="" method="GET">
                    <div class="row align-items-center g-3">
                        <div class="col-md-3">
                            <div class="form-check">
                                <input id="parking" name="parking" class="form-check-input" type="checkbox" <?php echo $parking_requested ? 'checked' : '' ?>>
                                <label class="form-check-label" for="parking">Disponibilità Parcheggio</label>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="input-group">
                                <label class="input-group-text" for="vote_requested">Voto Minimo</label>
                                <select class="form-select" id="vote_requested" name="vote_requested">
                                    <option value="0" <?php echo $vote_requested == 0 ? 'selected' : '' ?>>Qualsiasi</option>
                                    <option value="5" <?php echo $vote_requested == 5 ? 'selected' : '' ?>>⭐⭐⭐⭐⭐</option>
                                    <option value="4" <?php echo $vote_requested == 4 ? 'selected' : '' ?>>⭐⭐⭐⭐</option>
                                    <option value="3" <?php echo $vote_requested == 3 ? 'selected' : '' ?>>⭐⭐⭐</option>
                                    <option value="2" <?php echo $vote_requested == 2 ? 'selected' : '' ?>>⭐⭐</option>
                                    <option value="1" <?php echo $vote_requested == 1 ? 'selected' : '' ?>>⭐</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary ">Applica Filtri</button>
                            <a href="index.php" class="btn btn-danger">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive bg-white rounded shadow-sm p-3">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th class="col-3">Nome</th>
                    <th class="col-5">Descrizione</th>
                    <th>Parcheggio</th>
                    <th>Voto</th>
                    <th>Distanza dal centro</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($hotels as $hotel) {

                    if ($parking_requested && !$hotel['parking']) {
                        continue;
                    }
                    
                    if ($vote_requested > 0 && $hotel['vote'] < $vote_requested) {
                        continue;
                    }

                    ?>
                        <tr>
                            <td class="fw-bold"><?php echo $hotel['name'] ?></td>
                            <td><?php echo $hotel['description'] ?></td>
                            <td><?php echo $hotel['parking'] ? '<span class="badge bg-success">Si</span>' : '<span class="badge bg-danger">No</span>' ?></td>
                            <td><?php echo $hotel['vote'] ?> / 5</td>
                            <td><?php echo $hotel['distance_to_center'] ?> km</td>
                        </tr>
                    <?php
                }
                ?>
            </tbody>
            </table>
        </div>
    </div>
</body>
</html>