<?php
session_start();

class UserAuth
{
    private $filename;

    public function __construct($filename = "msg.dat")
    {
        $this->filename = $filename;
    }

    public function login($uname, $password)
    {
        if (!file_exists($this->filename)) {
            return false;
        }

        $data = file($this->filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $user = [];
        foreach ($data as $line) {
            if (strpos($line, "-----------------") !== false) {
                if (isset($user['Användarnamn']) && $user['Användarnamn'] === $uname) {
                    if (isset($user['Lösenord']) && password_verify($password, $user['Lösenord'])) {
                        $_SESSION['inloggad'] = true;    // Användaren har anget rätt uppgifter.
                        $_SESSION['user'] = $user['Användarnamn'];
                        return $user;
                    } else {
                        return false;
                    }
                }
                $user = [];
            } else {
                $parts = explode(": ", $line);
                if (count($parts) === 2) {
                    $user[$parts[0]] = $parts[1];
                }
            }
        }

        return false; // Ingen användare hittad
    }
}
?>