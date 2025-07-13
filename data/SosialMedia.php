<?php
class SosialMedia
{
    public string $name;
}
// final Class sudah tidak bisa diturukan lagi
final class Facebook extends SosialMedia {}

// class FakeFacebook extends Facebook {}

class Instagram
{
    // final function tidak dapat di override
    final public function login(string $username, string $password): bool
    {
        return true;
    }
}

class FakeInstagram extends Instagram
{
    // function login(string $username, string $password): bool
    // {
    //     return false;
    // }
}
