<?php

require('../admin/config.php');

if (!isset($_SESSION['lesson_list_'])) {
    $_SESSION['lesson_list_'] = [];
}

if (isset($_POST['add'])) {
    $newLesson = $_POST['lesson'];
    if (!empty($newLesson)) {
        $_SESSION['lesson_list_'][] = $newLesson;
    }
}

if (isset($_POST['delete'])) {
    $index = $_POST['delete'];
    if (isset($_SESSION['lesson_list_'][$index])) {
        unset($_SESSION['lesson_list_'][$index]);
        $_SESSION['lesson_list_'] = array_values($_SESSION['lesson_list_']);
    }
}

$user_username = $_SESSION['username'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="../admin/app.js"></script>
    <link rel="stylesheet" href="./user.css">
    <meta http-equiv="refresh" charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ՈՒսանող</title>
</head>
<body>
    <header>
        <section>
            <a href="../login/login.php">LearnSphere</a>
            <div>
                <?php
                    echo '<p> '. $user_username .' </p>';
                
                ?>
            </div>
        </section>
    </header>
    <main>
        <form method="post" class="sections" style='align-items:center;'>
            <input id="inp" name="lesson" type="text" placeholder="Ավելացնել">
            <button name="add" id="add">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                </svg>
            </button>
        </form>
        <h2>Բաժիններ</h2>
        <hr class="hr">
        <?php


            foreach ($_SESSION['lesson_list_'] as $index => $lesson) {
                echo '<form action="" method="post" style="align-items:center;">
                <section class="sections">
                    <div class="list">
                        <section style="display: flex;justify-content: space-between; align-items: center;width: 100%">
                            <span>'. $lesson . '</span>
                            <button name="addDiv_'.$index.'" style="background: none;border: none;font-size:18px;">+</button>
                        </section>
                        <div class="dropdowns">
                            <section class="sect" style="width: 86.1%">
                                <form method="post" >';

                $type_id = $index + 1;

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {  
                    $formLesname = isset($_POST['lesname']) ? $_POST['lesname'] : '';
                    $formLescount = isset($_POST['lescount']) ? $_POST['lescount'] : '';
                    $formCost = isset($_POST['cost']) ? $_POST['cost'] : '';
                    $lessonId = isset($_POST['lesson_id']) ? $_POST['lesson_id'] : '';

                    if (isset($_POST['addDiv_'. $index .''])) {
                        echo '  <span>Դասը  <input name="lesname" type="text" style="width: 13%;" required></span>
                                <span>1 Դասի արժեքը  <input style="width: 10%;" type="number" name="cost" required></span>
                                <span>Դասերի քանակները  </span>
                                <input name="lescount" min="1" max="40" style="width: 8%;" type="number" required>
                                <button name="sub_'.$index.'" style="margin-left:1%;padding: 3px 5px;border-radius: 2%;background-color: #2020ff;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                        <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
                                    </svg>
                                </button>
                                <button name="del" style="margin-left:1%;padding: 3px 5px;border-radius: 2%;background-color: red;color: white;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                                    </svg>
                                </button>';
                    }
                
                    if (isset($_POST['sub_'.$index.''])) {
                        if ($lessonId) {

                            $sql = "UPDATE `lessons` SET lesname = '$formLesname', cost = $formCost, lescount = $formLescount WHERE id = $lessonId";
                        } else {

                            $sql = "INSERT INTO `lessons` (lesname, cost, lescount, lesson_type_id) VALUES ('$formLesname', $formCost, $formLescount, $type_id)";
                        }
                        mysqli_query($connection, $sql);

                    }                          


                }

                if (isset($_POST['del'])) {  
                    $lessId = $_POST['lessId'];
                    $sql = "DELETE FROM `lessons` WHERE id = $lessId";
                    mysqli_query($connection, $sql);
                }

                $lessonSql = "SELECT * FROM lessons WHERE lesson_type_id = $type_id";
                $lessons = mysqli_query($connection, $lessonSql);
                $lessArr = array();
                while ($row = mysqli_fetch_array($lessons)) {
                    $lessArr[] = $row;
                }


                echo "</form>";

                for ($i = 0; $i < count($lessArr); $i++) {

                    $id = $lessArr[$i]['id'];

                    echo '
                        <section class="added_div" id="lesson_' . $id . '">
                            <span>Դասը ' . $lessArr[$i]['lesname'] . '</span>
                            <span>1 Դասի արժեքը ' . $lessArr[$i]['cost'] . '</span>
                            <span>Դասերի քանակները ' . $lessArr[$i]['lescount'] . '</span>
                            <button type="button" class="edit" onclick="editLesson('.$id.', '.$index.')" style="margin-left:1%;padding: 3px 5px;border-radius: 2%;background-color: yellow;">
                               <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                    <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708l-1.585-1.585z"/>
                                </svg>
                            </button>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="lessId" value="' . $id . '">
                                <button type="submit" class="del" name="del" style="margin-left:1%;height: 87%;padding: 3px 5px;border-radius: 2%;background-color: red;color: white;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                    <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                                </svg>
                                </button>
                            </form>
                            <input type="checkbox" id="checkbox_' . $id . '" class="checkbox" onclick="check('. $id .')">
                            <br>
                        </section>
                        <hr style="margin-top: 1%; width: 100%;">
                        <br>
                    ';
                }


                echo '</section>
                        </div>
                    </div>
                    <button type="submit" name="delete" value="' . $index . '" class="delete_list" style="background-color: red; border: none;padding: 8px 11px;height: 1%;">
                        <svg style="color: #fff;" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                            <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                        </svg>
                    </button>
                </section>
            </form>';

            }


        ?>
        <form action="" method="post" style="margin-top: 20%">
            <section class="money">
                <div>
                    <p>Ընդհանուր Գումար:</p>
                    <span id="total">0</span>
                </div>
                <div class="discount">
                    <p>Զեղչ:</p>
                    <?php
                        foreach ($_SESSION['Users_List'] as $user) {
                            if ($user_username == htmlspecialchars($user['username'])) {
                                echo '<span style="display: flex;" id="discount_percentage">' . htmlspecialchars($user['discount']) . ' <span>%</span> </span>';
                                $_SESSION['discount'] = $user['discount'];
                            }
                        }
                    ?>
                </div>
                <div>
                    <p>Զեղչված Գումար:</p>
                    <span id="final_amount">0</span>
                </div>
            </section>
        </form>

        <form method="post" action="./payment.php">
            <section class="mailing">
                <input type="text" placeholder="Email" name="email" id="mail">
                <button type="submit" name="pay" id="buy">Ուղարկել</button>
            </section>
        </form>
    </main>
    
</body>
</html>