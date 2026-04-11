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

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <div class="container-fluid">

        <h1>Hotel</div>

        <hr class="mb-1">

        <h2>Filtri</h2>

        <form action="">
            <div class="d-flex mb-3">
                <div class="form-control">
                    <div class="form-check">
                        <input id="parking" name="parking" class="form-check-input" type="checkbox">
                        <label for="parking">Disponibilità Parcheggio</label>
                    </div>
                </div>
                
                <div class="form-control">
                    <div class="input-group mb-3">
                        <label class="input-group-text" for="vote_requested">Voto Minimo</label>
                        <select class="form-select" id="vote_requested" name="vote_requested">
                            <option selected>Seleziona...</option>
                            <option value="1">⭐</option>
                            <option value="2">⭐⭐</option>
                            <option value="3">⭐⭐⭐</option>
                            <option value="4">⭐⭐⭐⭐</option>
                            <option value="5">⭐⭐⭐⭐⭐</option>
                        </select>
                    </div>
                </div>
            </div>
                
            <button>Filtra</button>

        </form>

        <hr class="mb-1">
        
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Descrizione</th>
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
                            <td><?php echo $hotel['name'] ?></td>
                            <td><?php echo $hotel['description'] ?></td>
                            <td><?php echo $hotel['parking'] ? 'Si' : 'No' ?></td>
                            <td><?php echo $hotel['vote'] ?></td>
                            <td><?php echo $hotel['distance_to_center'] ?></td>
                        </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>