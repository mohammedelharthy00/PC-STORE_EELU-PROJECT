        <?php
        session_start();
        include "../core/conn.php";
        include "../core/Validation.php";
        include "../core/sessions.php";
        include "../core/helpers.php";
        if (postMethod()) {
            $errors = [];
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            //name validation
            if (required($name)) {
                $errors[] = "name is required ";
            } elseif (minInput($name, 4)) {
                $errors[] = "name must be at least 4 characters";
            } elseif (maxInput($name, 20)) {
                $errors[] = "name must be less than 20 characters";
            } elseif (isNotString($name)) {
                $errors[] = "name must not contain numbers";
            } elseif (english_only($name)) {
                $errors[] = "name must be English letters only";
            }
            // email validation
            if (required($email)) {
                $errors[] = "email is required ";
            } elseif (emailInput($email)) {
                $errors[] = "invalid email";
            }
            //password validarion 
            if (required($password)) {
                $errors[] = "password is required";
            } elseif (minInput($password, 8)) {
                $errors[] = "password must be at least 8 characters";
            } elseif (maxInput($password, 16)) {
                $errors[] = "password must be less than 16 characters";
            }
            // send errrors to register
            if (!empty($errors)) {
                sessionStor("error", $errors);
                header("Location: ../auth/register.php");
                exit;
            }
            // check email exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                sessionStor("error", ["Email already exists"]);
                header("Location: ../auth/register.php");
                exit;
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $role = 'user';
                $stmt = $conn->prepare("INSERT INTO `users` (name,email,password,role) VALUES(?,?,?,?)");
                $stmt->bind_param("ssss", $name, $email, $hashed_password,$role);
                if ($stmt->execute()) {
                    sessionStor('user',[
                        'name' => $name,
                        'email' => $email,
                        'role' => $role
                        ]);
                    header("Location:../auth/login.php");
                    exit;
                } else {
                    sessionStor("error", $errors);
                    header("location:../auth/register.php");
                    exit;
                }
            }
        }
