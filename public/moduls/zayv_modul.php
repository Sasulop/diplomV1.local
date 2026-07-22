<?php
require_once __DIR__ . '/../../config/database.php';
if (isset($_GET['add_car'])) {
    $car_id = (int)$_GET['add_car'];
    $_SESSION['form_cars'][] = $car_id;
    header("Location: zayv.php");
    exit;
}
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_SESSION['user_id'])) {
        header("Location: reg.php");
        exit;
    try {

    $pdo->beginTransaction();

    $cars = $_POST['cars'] ?? [];
    $highway_id = (int)$_POST['highway_id'];
    $highway_hours = (int)$_POST['highway_hours'];
    $date = $_POST['start_date'];
    $time = $_POST['start_time'];
    $user_id = $_SESSION['user_id'];

    if (!$date || !$time || !$highway_id || empty($cars)) {
        throw new Exception("Не заполнены обязательные поля");
    }


    $totalCarHours = 0;
    foreach ($cars as $car) {
        $totalCarHours += (int)$car['hours'];
    }

    if ($totalCarHours !== $highway_hours) {
        throw new Exception("Сумма часов машин не совпадает с часами аренды трассы");
    }


    $stmt = $pdo->prepare("SELECT price FROM highways WHERE id = ?");
    $stmt->execute([$highway_id]);
    $highway_price = $stmt->fetchColumn();

    if (!$highway_price) {
        throw new Exception("Трасса не найдена");
    }

    $total_amount = $highway_price * $highway_hours;


    $carIds = array_column($cars, 'id');
    $placeholders = implode(',', array_fill(0, count($carIds), '?'));

    $stmt = $pdo->prepare("SELECT id, price FROM car WHERE id IN ($placeholders)");
    $stmt->execute($carIds);

    $carPrices = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);


    foreach ($cars as $car) {

        $car_id = (int)$car['id'];
        $hours = (int)$car['hours'];

        if (!isset($carPrices[$car_id])) {
            throw new Exception("Машина ID $car_id не найдена");
        }

        $total_amount += $carPrices[$car_id] * $hours;
    }

    $start_datetime = $date . ' ' . $time . ':00';
    $current_date = date('Y-m-d');

    $stmt = $pdo->prepare("
        INSERT INTO Application 
        (Start_date, time, user_id, total_amount, status_id)
        VALUES (?, ?, ?, ?, ?)
    ");

    $status_id = 1;

    $stmt->execute([
        $current_date,
        $start_datetime,
        $user_id,
        $total_amount,
        $status_id
    ]);

    $application_id = $pdo->lastInsertId();


    $stmtPosition = $pdo->prepare("
        INSERT INTO Application_position 
        (service_id, application_id, car_id, highway_id, quantity, the_amount, type_object)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $service_id = 1;

 
    $stmtPosition->execute([
        $service_id,
        $application_id,
        null,
        $highway_id,
        $highway_hours,
        $highway_price * $highway_hours,
        'highway'
    ]);


    foreach ($cars as $car) {

        $car_id = (int)$car['id'];
        $hours = (int)$car['hours'];
        $amount = $carPrices[$car_id] * $hours;

        $stmtPosition->execute([
            $service_id,
            $application_id,
            $car_id,
            null,
            $hours,
            $amount,
            'car'
        ]);
    }

 
    $stmtHistory = $pdo->prepare("
        INSERT INTO History (user_id, Application_id, date, rental_hours)
        VALUES (?, ?, ?, ?)
    ");

    $stmtHistory->execute([
        $user_id,
        $application_id,
        $current_date,
        $highway_hours
    ]);
    
    $pdo->commit();

} catch (Exception $e) {

    $pdo->rollBack();
    error_log("Ошибка создания заявки: " . $e->getMessage());
    echo "Ошибка при создании заявки: " . $e->getMessage();
}}}
   print_r($_SESSION['form_cars']);     
$stmt = $pdo->query("SELECT 
        c.id,
        c.price,
        CONCAT(s.name, ' ', m.model_name) as model
    FROM car c
    LEFT JOIN model m ON c.model = m.id
    LEFT JOIN stamp_car s ON m.stamp_car_id = s.id");
    $carss = $stmt->fetchAll(PDO::FETCH_ASSOC);


      $stmt = $pdo->query("
    SELECT id, name,price
    FROM highways
");
$highways = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="str7">
<?php
echo '<pre>';
print_r($_SESSION['form_cars'] ?? []);
echo '</pre>';
?>
            <div class="name_zav">Заявка</div>
            <div class="opis_zav">Оформите аренду — и почувствуйте, как оживает трасса.</div>
            <form class="block_zav" method="POST" action="">

    <div class="block_zav_one">

        <div class="text_zav">Авто</div>

        <div id="cars_container">
<?php
$formCars = $_SESSION['form_cars'] ?? [];

// если нет машин в сессии — создаём одну пустую
if (empty($formCars)) {
    $formCars[] = null;
}

foreach ($formCars as $index => $car_id):
?>
    <div class="car_row">

        <select name="cars[<?= $index ?>][id]"
                class="s_redact_zav car-select"
                required>

            <option value="">Выберите авто</option>

            <?php foreach ($carss as $car): ?>
                <option value="<?= $car['id'] ?>"
                    <?= ((int)$car_id === (int)$car['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($car['model']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <select name="cars[<?= $index ?>][hours]"
                class="s_redact_zav car-hours"
                required>

            <option value="1">1 час</option>
            <option value="2">2 часа</option>
            <option value="3">3 часа</option>

        </select>

        <button type="button" class="remove_car">✖</button>

    </div>
<?php endforeach; ?>
</div>

        <button type="button" id="add_car_btn" class="add_car">
            + Добавить авто
        </button>

        <div class="text_zav">Дата</div>
        <input class="area" type="date" name="start_date" required>

    </div>

    <div class="block_zav_two">

        <div class="text_zav">Трасса</div>
        <select class="s_redact_zav" name="highway_id" required>
           <?php foreach($highways as $hig): ?>
                    <option value="<?= $hig['id'] ?>"
                            data-price="<?= $hig['price'] ?>">
                        <?= $hig['name'] ?>
                    </option>
                <?php endforeach;
                 ?>

        </select>

        <div class="text_zav">Номер Телефона</div>
        <input class="area" name="phone" required>

        <div class="rasp_vrem">
            <div>
                <div class="text_zav">Время</div>
                <input type="time" class="dop" name="start_time" required>
            </div>

            <div>
                <div class="text_zav">На сколько</div>
                <input type="number" class="dop" id="highway-hours"
                       name="highway_hours" min="1" required readonly>
            </div>
        </div>

    </div>

    <div class="top_zav">
        <button type="submit" class="otp_zav">Отправить</button>

        <div class="obl_box">
            <input type="checkbox" class="sog" required>
            <div class="text_sogl">
                Оставляя свои контактные данные вы соглашаетесь на обработку персональных данных
            </div>
        </div>
        <div class="price-summary">
    <p>Сумма машин: <span id="cars-total">0</span> ₽</p>
    <p>Сумма трассы: <span id="highway-total">0</span> ₽</p>
    <h3>Итого: <span id="grand-total">0</span> ₽</h3>
</div>
    </div>
</form>
</div>









<?php
?>

    <script>

const carsFromDB = <?= json_encode($carss) ?>;

document.addEventListener("DOMContentLoaded", function() {

    const form = document.querySelector("form");
    const carsContainer = document.getElementById('cars_container');
    const addCarBtn = document.getElementById('add_car_btn');
    const highwayInput = document.getElementById("highway-hours");
    const highwaySelect = document.querySelector("select[name='highway_id']");

    let carIndex = document.querySelectorAll(".car_row").length;
         
    function recalc() {

        let totalHours = 0;
        let carsTotal = 0;

        document.querySelectorAll(".car_row").forEach(function(row) {

            const carSelect = row.querySelector("select[name*='[id]']");
            const hoursSelect = row.querySelector(".car-hours");

            if (!carSelect || !hoursSelect) return;

            const hours = parseInt(hoursSelect.value) || 0;
            const selectedCarId = parseInt(carSelect.value);

            const carData = carsFromDB.find(c => parseInt(c.id) === selectedCarId);

            const price = carData ? parseInt(carData.price) : 0;

            totalHours += hours;
            carsTotal += hours * price;
        });

        highwayInput.value = totalHours;


        const highwayPrice = parseInt(
            highwaySelect.selectedOptions[0]?.dataset.price
        ) || 0;

        const highwayTotal = totalHours * highwayPrice;
        const grandTotal = carsTotal + highwayTotal;

        document.getElementById("cars-total").innerText = carsTotal;
        document.getElementById("highway-total").innerText = highwayTotal;
        document.getElementById("grand-total").innerText = grandTotal;

    }
    carsContainer.addEventListener("change", function(e) {
    if (e.target.classList.contains("car-hours") ||
        e.target.classList.contains("car-select")) {
        recalc();
    }
    recalc();
});

carsContainer.addEventListener("click", function(e) {
    if (e.target.classList.contains("remove_car")) {
        e.target.closest(".car_row").remove();
        recalc();
    }
});        
    form.addEventListener("submit", function(e) {

        let totalCarHours = 0;
        document.querySelectorAll(".car-hours").forEach(function(select) {
            totalCarHours += parseInt(select.value) || 0;
        });

        let highwayHours = parseInt(highwayInput.value) || 0;

        if (totalCarHours !== highwayHours) {
            e.preventDefault();
            alert("Суммарное время машин должно быть равно времени аренды трассы");
        }
    });


    addCarBtn.addEventListener('click', function() {

        const carRow = document.createElement('div');
        carRow.classList.add('car_row');

        let carOptions = '<option value="">Выберите авто</option>';

        carsFromDB.forEach(function(car) {
            carOptions += `
                <option value="${car.id}">
                    ${car.model}
                </option>
            `;
        });

        carRow.innerHTML = `
            <select name="cars[${carIndex}][id]" 
                    class="s_redact_zav car-select" 
                    required>
                ${carOptions}
            </select>

            <select name="cars[${carIndex}][hours]" 
                    class="s_redact_zav car-hours" 
                    required>
                <option value="1">1 час</option>
                <option value="2">2 часа</option>
                <option value="3">3 часа</option>
            </select>

            <button type="button" class="remove_car">✖</button>
        `;

        carsContainer.appendChild(carRow);

        carIndex++;
    });


    highwaySelect.addEventListener("change", recalc);
    recalc();        
    

});

</script>