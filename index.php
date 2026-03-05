<?php
if (isset($_POST["submit"])) {
    $_SESSION['FOUNDATION'] = $_POST['FOUNDATION'];
    $_SESSION['BLUSH'] = $_POST['BLUSH'];
    $_SESSION['LIPS'] = $_POST['LIPS'];
    $_SESSION['MASCARA'] = $_POST['MASCARA'];
    $_SESSION['EYE'] = $_POST['EYE'];

    foundation();
    blush();
    lips();
    mascara();
    eye();
    TOTAL();
}

function foundation(): void
{
    switch ($_SESSION['FOUNDATION']) {
        case 'Airy Matte Cushion':
            $_SESSION['foundation-cost'] = '599';
            break;
        case 'Soft Blur Powder':
            $_SESSION['foundation-cost'] = '609';
            break;
        case 'Radiant Glow Filter':
            $_SESSION['foundation-cost'] = '700';
            break;
        case 'Airy Matte Perfecting':
            $_SESSION['foundation-cost'] = '999';
            break;
        case 'Soft Blur Liquid':
            $_SESSION['foundation-cost'] = '449';
            break;
        default:
            $_SESSION['foundation-cost'] = 0;
            break;
    }
}

function blush(): void
{
    switch ($_SESSION['BLUSH']) {
        case 'Soft Blur Powder Blush':
            $_SESSION['blush-cost'] = '399';
            break;
        case 'Pop Blush Stamp':
            $_SESSION['blush-cost'] = '549';
            break;
        case 'Dual Blush Palette Powder':
            $_SESSION['blush-cost'] = '499';
            break;
        case 'Dual Blush Cream+Powder':
            $_SESSION['blush-cost'] = '600';
            break;
        case 'Water Tint':
            $_SESSION['blush-cost'] = '349';
            break;
        default:
            $_SESSION['blush-cost'] = 0;
            break;
    }
}

function lips(): void
{
    switch ($_SESSION['LIPS']) {
        case 'Liquid Lipstick':
            $_SESSION['lips-cost'] = '329';
            break;
        case 'Pillow Matte':
            $_SESSION['lips-cost'] = '550';
            break;
        case 'Airy Matte Tint':
            $_SESSION['lips-cost'] = '640';
            break;
        case 'Lip Liner':
            $_SESSION['lips-cost'] = '439';
            break;
        case 'Lip Butter':
            $_SESSION['lips-cost'] = '339';
            break;
        default:
            $_SESSION['lips-cost'] = 0;
            break;
    }
}

function mascara(): void
{
    switch ($_SESSION['MASCARA']) {
        case 'Waterproof Mascara Brown':
            $_SESSION['mascara-cost'] = '399';
            break;
        case 'Waterproof Mascara Black':
            $_SESSION['mascara-cost'] = '399';
            break;
        case 'Brow Lock Mascara':
            $_SESSION['mascara-cost'] = '349';
            break;
        case 'Mini Brow Lock':
            $_SESSION['mascara-cost'] = '299';
            break;
        case 'Mascara Remover':
            $_SESSION['mascara-cost'] = '399';
            break;
        default:
            $_SESSION['mascara-cost'] = 0;
            break;
    }
}

function eye(): void
{
    switch ($_SESSION['EYE']) {
        case 'Eyeshadow Palette Nude':
            $_SESSION['eye-cost'] = '499';
            break;
        case 'Eyeshadow Palette Pink Tulle':
            $_SESSION['eye-cost'] = '499';
            break;
        case 'Waterproof Gel Eyeliner':
            $_SESSION['eye-cost'] = '349';
            break;
        case 'Waterproof Liquid Liner':
            $_SESSION['eye-cost'] = '349';
            break;
        case 'Eye Stacks Full':
            $_SESSION['eye-cost'] = '599';
            break;
        default:
            $_SESSION['eye-cost'] = 0;
            break;
    }
}

function TOTAL()
{
    $_SESSION['TOTAL'] = $_SESSION['foundation-cost'] + $_SESSION['blush-cost'] + $_SESSION['lips-cost'] + $_SESSION['mascara-cost'] + $_SESSION['eye-cost'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make up </title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, rgba(236, 117, 188, 0.4) 0%, rgba(233, 154, 200, 0.4) 100%), url('tulip.jpg') center/cover no-repeat fixed;
            background-attachment: fixed;
            font-family: 'Poppins', 'Arial', sans-serif;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 245, 250, 0.6);
            border-radius: 30px;
            padding: 50px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(3px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .container::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            background: rgba(139, 92, 246, 0.08);
            border-radius: 50%;
        }

        .container::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -150px;
            width: 500px;
            height: 500px;
            background: rgba(168, 85, 247, 0.06);
            border-radius: 50%;
        }

        h1 {
            color: #D64B8A;
            text-align: center;
            font-size: 3.5em;
            margin-bottom: 10px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.05);
            letter-spacing: 1px;
            font-weight: 700;
        }

        .subtitle {
            text-align: center;
            color: #E85A9F;
            font-size: 1.2em;
            margin-bottom: 40px;
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #FAFAF8;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(107, 76, 138, 0.12);
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
        }

        thead {
            background: linear-gradient(135deg, #E85A9F 0%, #F06BA5 100%);
            color: #FAFAF8;
            font-weight: 600;
            font-size: 1em;
            letter-spacing: 0.5px;
        }

        th {
            padding: 20px;
            text-align: center;
            border-bottom: 2px solid #FFB6D9;
        }

        td {
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid #FFD9EB;
            color: #D64B8A;
        }

        tbody tr:hover {
            background-color: #FFE4F0;
            transition: background-color 0.3s ease;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        input[type="radio"] {
            accent-color: #E85A9F;
            cursor: pointer;
            width: 18px;
            height: 18px;
            margin-right: 8px;
        }

        label {
            color: #D64B8A;
            cursor: pointer;
            font-weight: 500;
        }

        .submit-section {
            text-align: center;
            margin: 30px 0;
            position: relative;
            z-index: 1;
        }

        input[type="submit"], input[type="reset"] {
            background: rgba(232, 90, 159, 0.4);
            backdrop-filter: blur(10px);
            color: #D64B8A;
            border: 2px solid rgba(255, 255, 255, 0.5);
            padding: 15px 45px;
            font-size: 1.05em;
            font-weight: 600;
            border-radius: 25px;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(232, 90, 159, 0.2);
            transition: transform 0.2s ease, box-shadow 0.2s ease, backdrop-filter 0.2s ease;
            letter-spacing: 0.5px;
            margin: 0 10px;
        }

        input[type="submit"]:hover, input[type="reset"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(232, 90, 159, 0.3);
            backdrop-filter: blur(15px);
            background: rgba(232, 90, 159, 0.5);
        }

        input[type="submit"]:active, input[type="reset"]:active {
            transform: translateY(0);
        }

        .result-section {
            background-color: rgba(255, 245, 250, 0.6);
            border-radius: 15px;
            padding: 35px;
            margin-top: 40px;
            position: relative;
            z-index: 1;
            box-shadow: 0 8px 20px rgba(214, 75, 138, 0.12);
            border: 1px solid rgba(255, 182, 217, 0.5);
        }

        .result-group {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .result-group label {
            min-width: 160px;
            font-weight: 600;
            color: #D64B8A;
            letter-spacing: 0.3px;
        }

        input[type="text"] {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #FFB6D9;
            border-radius: 8px;
            background-color: white;
            color: #D64B8A;
            font-weight: 500;
            font-size: 1em;
        }

        input[type="text"]:disabled {
            background-color: #FFE4F0;
            cursor: not-allowed;
            border-color: #FFD9EB;
        }

        .divider {
            border: none;
            border-top: 2px solid #FFB6D9;
            margin: 25px 0;
        }

        .total-section {
            background: rgba(232, 90, 159, 0.4);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            margin-top: 20px;
            border: 2px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 6px 20px rgba(232, 90, 159, 0.2);
        }

        .total-section label {
            color: #D64B8A;
            font-size: 1.1em;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .total-section input[type="text"] {
            background: rgba(255, 245, 250, 0.6);
            backdrop-filter: blur(5px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            color: #D64B8A;
            font-size: 1.3em;
            font-weight: 700;
            text-align: center;
            max-width: 350px;
            margin: 12px auto 0;
            display: block;
            padding: 15px;
            border-radius: 8px;
        }

        form {
            position: relative;
            z-index: 1;
        }

        center {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            width: 100%;
        }
    </style>
</head>

<body>
    <center>
        <div class="container">

            <h1>˚˖𓍢ִ໋💅🏻✧˚.🎀༘⋆ </h1>
            <p class="subtitle">Beauty Products</p>
            <p class="subtitle">ZOSHERA</p>

            <form method="post">
            <table>
                <thead>
                    <th>Foundation</th>
                    <th>Blush</th>
                    <th>Lips</th>
                    <th>Mascara</th>
                    <th>Eye</th>
                </thead>

                <tbody>
                    <?php
                    $FOUNDATION = array('Airy Matte Cushion', 'Soft Blur Powder', 'Radiant Glow Filter', 'Airy Matte Perfecting', 'Soft Blur Liquid');
                    $BLUSH = array('Soft Blur Powder Blush', 'Pop Blush Stamp', 'Dual Blush Palette Powder', 'Dual Blush Cream+Powder', 'Water Tint');
                    $LIPS = array('Liquid Lipstick', 'Pillow Matte', 'Airy Matte Tint', 'Lip Liner', 'Lip Butter');
                    $MASCARA = array('Waterproof Mascara Brown', 'Waterproof Mascara Black', 'Brow Lock Mascara', 'Mini Brow Lock', 'Mascara Remover');
                    $EYE = array('Eyeshadow Palette Nude', 'Eyeshadow Palette Pink Tulle', 'Waterproof Gel Eyeliner', 'Waterproof Liquid Liner', 'Eye Stacks Full');

                    for ($i = 0; $i <= 4; $i++) {
                        echo '<tr>';
                        echo '<td><input type="radio" name="FOUNDATION" id="foundation-' . $FOUNDATION[$i] . '" value="' . $FOUNDATION[$i] . '"> <label for="foundation-' . $FOUNDATION[$i] . '">' . $FOUNDATION[$i] . '</label></td>';
                        echo '<td><input type="radio" name="BLUSH" id="blush-' . $BLUSH[$i] . '" value="' . $BLUSH[$i] . '"> <label for="blush-' . $BLUSH[$i] . '">' . $BLUSH[$i] . '</label></td>';
                        echo '<td><input type="radio" name="LIPS" id="lips-' . $LIPS[$i] . '" value="' . $LIPS[$i] . '"> <label for="lips-' . $LIPS[$i] . '">' . $LIPS[$i] . '</label></td>';
                        echo '<td><input type="radio" name="MASCARA" id="mascara-' . $MASCARA[$i] . '" value="' . $MASCARA[$i] . '"> <label for="mascara-' . $MASCARA[$i] . '">' . $MASCARA[$i] . '</label></td>';
                        echo '<td><input type="radio" name="EYE" id="eye-' . $EYE[$i] . '" value="' . $EYE[$i] . '"> <label for="eye-' . $EYE[$i] . '">' . $EYE[$i] . '</label></td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>

            <div class="submit-section">
                <input type="submit" name="submit" value="Total">
            </div>
            </form>

            <div class="result-section">
                <div class="result-group">
                    <label for="foundation">FOUNDATION:</label>
                    <input type="text" id="foundation" value="<?= isset($_SESSION['FOUNDATION']) ? $_SESSION['FOUNDATION'] . ' - ₱ ' . $_SESSION['foundation-cost'] : '' ?>" disabled>
                </div>

                <div class="result-group">
                    <label for="blush">BLUSH:</label>
                    <input type="text" id="blush" value="<?= isset($_SESSION['BLUSH']) ? $_SESSION['BLUSH'] . ' - ₱ ' . $_SESSION['blush-cost'] : '' ?>" disabled>
                </div>

                <div class="result-group">
                    <label for="lips">LIPS:</label>
                    <input type="text" id="lips" value="<?= isset($_SESSION['LIPS']) ? $_SESSION['LIPS'] . ' - ₱ ' . $_SESSION['lips-cost'] : '' ?>" disabled>
                </div>

                <div class="result-group">
                    <label for="mascara">MASCARA:</label>
                    <input type="text" id="mascara" value="<?= isset($_SESSION['MASCARA']) ? $_SESSION['MASCARA'] . ' - ₱ ' . $_SESSION['mascara-cost'] : '' ?>" disabled>
                </div>

                <div class="result-group">
                    <label for="eye">EYE:</label>
                    <input type="text" id="eye" value="<?= isset($_SESSION['EYE']) ? $_SESSION['EYE'] . ' - ₱ ' . $_SESSION['eye-cost'] : '' ?>" disabled>
                </div>

                <hr class="divider">

                <div class="total-section">
                    <label for="total">TOTAL COST:</label>
                    <input type="text" id="total" value="<?= isset($_SESSION['TOTAL']) ? '₱' . $_SESSION['TOTAL'] : '' ?>" disabled>
                </div>
            </div>

        </div>
    </center>
</body>

</html>