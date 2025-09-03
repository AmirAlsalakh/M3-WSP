<?php

class User
{
    public $fname;
    public $lname;
    public $uname;
    public $password;

    public function __construct($fname, $lname, $uname, $password)
    {
        $this->fname = $this->cleanData($fname);
        $this->lname = $this->cleanData($lname);
        $this->uname = $this->cleanData($uname);
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    private function cleanData($data)
    {
        $data = strip_tags($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    public function save($filename = "msg.dat")
    {
        $output = "Förnamn: " . $this->fname . "\n";
        $output .= "Efternamn: " . $this->lname . "\n";
        $output .= "Användarnamn: " . $this->uname . "\n";
        $output .= "Lösenord: " . $this->password . "\n";
        $output .= "-----------------\n";

        file_put_contents($filename, $output, FILE_APPEND);
    }
}
