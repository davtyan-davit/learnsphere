<?php
require("../admin/config.php");

$adminPassword = 86610;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === 'Դասախոս' && $password === (string)$adminPassword) {
        header("Location: ../admin/admin.php");
        exit();
    }

    if (isset($_SESSION['Users_List']) && is_array($_SESSION['Users_List'])) {
        foreach ($_SESSION['Users_List'] as $user) {
            if (
                $username === $user['username'] &&
                $password === $user['password']
            ) {
                $_SESSION['username'] = $username;
                header("Location: ../user/user.php");
                exit();
            }
        }
    }

    header("Location: login.php?error=invalid_credentials");
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <script src="../admin/app.js"></script>
    <link rel="stylesheet" href="./login.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <header>
        <section>
            <p>LearnSphere</p>
            <div>
                <a href="#">Home</a>
                <a href="#about">About</a>
                <a href="#login">Log in</a>
            </div>
        </section>
    </header>
    <main>
        <section>
            <img width="100%" style="margin-top: -20%;" src="https://yti.edu/sites/default/files/styles/blogfeature_large/public/field/image/OrganizeSchoolLife.jpeg?itok=UUEdWEK-" alt="">
        </section>
        <hr style="border: none;" id="login">
        <section>
            <form class="login_body" action="login.php" method="post" >
                <section class="login">
                    <h1 style="font-size: 30px;margin-bottom: 1%;">Մուտք Գործել</h1>
                    <hr>
                    <section class="login_user">
                        <svg xmlns="http://www.w3.org/2000/svg"width="20" height="20" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664z"/>
                        </svg>
                        <input style="width: 21%;" name="username" id="login_username"  type="text">
                    </section>
                    <section class="login_user">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-key" viewBox="0 0 16 16">
                            <path d="M0 8a4 4 0 0 1 7.465-2H14a.5.5 0 0 1 .354.146l1.5 1.5a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0L13 9.207l-.646.647a.5.5 0 0 1-.708 0L11 9.207l-.646.647a.5.5 0 0 1-.708 0L9 9.207l-.646.647A.5.5 0 0 1 8 10h-.535A4 4 0 0 1 0 8m4-3a3 3 0 1 0 2.712 4.285A.5.5 0 0 1 7.163 9h.63l.853-.854a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.793-.793-1-1h-6.63a.5.5 0 0 1-.451-.285A3 3 0 0 0 4 5"/>
                            <path d="M4 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                        </svg>
                        <input style="width: 21%;" name="password" id="login_password"  type="password">
                    </section>
                    <button name="login">Մուտք Գործել</button>
                </section>
            </form>
            
        </section>
        <section id="about">
        <hr>
            <section class="about-container">
                <div class="about-header">
                    <h1>Մեր մասին</h1>
                    <p>LearnSphere - Ձեր կրթական ուղեկիցը</p>
                </div>
                <div class="about-content">
                    <div class="text-content">
                        <h2>Մեր նպատակները</h2>
                        <p>LearnSphere-ն կրթական հարթակ է, որը նախատեսված է ուսուցիչների և ուսանողների համար: Մեր նպատակն է պարզեցնել ուսումնական գործընթացը և ապահովել արդյունավետ հարթակ ուսուցիչների և սովորողների համար:</p>

                        <h2>Ուսուցիչների համար</h2>
                        <p>Ուսուցիչները կարող են մուտք գործել իրենց հաշիվները և ավելացնել, խմբագրել կամ ջնջել դասեր, ինչպես նաև ավելացնել ուսանողներին՝ տրամադրելով հատուկ զեղչեր յուրաքանչյուրի համար: Սա հնարավորություն է տալիս ուսուցիչներին հեշտությամբ կառավարել իրենց դասընթացները և հետևել ուսանողների առաջընթացին:</p>

                        <h2>Ուսանողների համար</h2>
                        <p>Ուսանողները կարող են մուտք գործել իրենց հաշիվներին, ընտրել իրենց ցանկալի դասերը, տեսնել դրանց արժեքը և ստանալ համապատասխան էլփոստի ծանուցում բոլոր մանրամասներով: Մենք ցանկանում ենք, որպեսզի մեր օգտագործողները ստանան լավագույն կրթական ծառայությունը՝ հեշտ և հասանելի կերպով:</p>

                        <h2>LearnSphere-ը</h2>
                        <p>LearnSphere-ը ստեղծվել է, որպեսզի ուսուցիչներն ու ուսանողները կարողանան միասին զարգացնել իրենց ուսումնական փորձը:</p>
                    </div>
                    <div class="image-content">
                        <img src="https://hasonss.com/blogs/wp-content/uploads/2024/01/online-classroom-learning-1-1-585x585.webp" alt="LearnSphere Image" />
                    </div>
                </div>
            </section>
        </section>
    </main>
    
</body>
</html>

