<?php

namespace App\Controllers;


class Authentication extends BaseController
{
    public function login()
    {
        $session = session();

        // Ha már bejelentkezett → átirányítás a /tasks oldalra
        if ($session->get('logged_in')) {
            return redirect()->to('/tasks');
        }

        return view('auth/login');
    }


    public function attempt()
    {
        // POST adat lekeres
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // felhasznalo ellenorzes
        if ($username === 'szilard' && $password === '12345') {
            $session = session();
            $session->set([
                'logged_in' => true,
                'username'  => $username
            ]);

            return redirect()->to('/tasks'); // sikeres belépés
        }

        // Hibás adatok esetén vissza a login oldalra hibaüzenettel
        return redirect()->back()->with('error', 'Hibás felhasználónév vagy jelszó!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('auth/login'));
    }
}
