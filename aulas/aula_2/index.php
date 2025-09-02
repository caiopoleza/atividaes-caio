<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <title>verificador do numero primo</title>
</head>


<body>

    <form method="POST" action="">

        <label for="numero_primo">verificar numero primo:</label>
        <input type="number" id="numero_primo" name="numero_primo" required>
        <button type="submit" name="verificar_primo">verificar</button>

    </form>

    <?php

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {


        if (isset($_POST['verificar_primo'])) {


            $numero = $_POST['numero_primo'];
            $ehprimo = true;

            if ($numero <= 1) {
                $ehprimo = false;
            } else {
                for ($i = 2; $i <= sqrt($numero); $i++) {
                    if ($numro % $i == 0) {
                        $ehprimo = false;
                        break;
                    };
                };
            };
            echo "o numero $numero e" . ($ehprimo ? 'primo' : 'não e primo');
        };
    };

    ?>

</body>

</html>