<?php
namespace Src\Models\Users;
use Src\Models\Users\User;
use Src\Services\Request;

class UsersAuthService{
    private static $jwtKey = 'ireokgjhsdkfdsak7834j34kldfdskhkfbcv';
    public static $loginMethod = 'jwt-refresh';

    public static function createToken(User $user): void{
        $token = $user->getId().':'.$user->getAuthToken();

        setcookie('token', $token, time()+60*60,'/', '', false, true);

    }
    public static function createJwtToken(User $user): string{
        $jwtHeader = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];
        $encodeJwtHeader = base64_encode(json_encode($jwtHeader));
        $jwtPayload = ['name' => $user->getNickname(),
            'deviceId' => "userDeviceId",
            'iat' => 9999999,
            'exp' => 9999999,
            'role' => $user->getRole(),
        ];
        $encodeJwtPayload = base64_encode(json_encode($jwtPayload));
        $jwtString = $encodeJwtHeader.'.'.$encodeJwtPayload;

        $jwtSign = hash_hmac('sha256', $jwtString, self::$jwtKey,  );
        $jwtToken = $jwtString.'.'.base64_encode($jwtSign);

        return $jwtToken;
    }
    public static function getUser($authMethods): ?User{
        $user = null;
        foreach($authMethods as $authMethod){
            $method = "getUserBy$authMethod";
            $user = self::$method();
            if($user) break;
        }
        if (!$user) $user = null;
        return $user ?? null;
    }
    public static function getUserRole($authMethods): string
    {
        $role = '';
        return  self::getUserRoleByJwt($userId);
    }

    public static function getUserByToken(): ?User{
        $token = $_COOKIE['token'] ?? '';
        if (empty($token)) {
            return null;
        }
        [$userId, $authToken] = explode(':', $token, 2);

        $user = User::getById((int) $userId);
        if ($user === null) {
            return null;
        }
        if ($user->getAuthToken() !== $authToken) {
            return null;
        }
        return $user;
    }
    public static function getUserByBasic(): ?User{
        $auth = $GLOBALS['request']->getAuthorizationData('Basic');
        if (!$auth) {
            return null;
        }
        [$nickname, $password] = explode(':', base64_decode($auth),2);
        $user = User::findOneByColumn('nickname', $nickname);
        if ($user === null) {
            return null;
        }
        if(!password_verify($password, $user->getPasswordHash())){
            return null;
        }
        return $user;
    }

    public static function getUserByBearer(): ?User{
        $token = $GLOBALS['request']->getAuthorizationData('Bearer');

        if (empty($token)) {
            return null;
        }
        if(str_contains($token, ':')){
            [$userId, $authToken] = explode(':', $token, 2);
        }

        if(isset($userId)){
            $user = User::getById((int) $userId);
            if ($user === null) {
                return null;
            }
            if ($user->getAuthToken() !== $authToken) {
                return null;
            }
            return $user;
        }
        return null;
    }

    public static function isValidJwt(string $jwtToken): bool
    {
        $token = explode('.', $jwtToken, 3);
        $tokenString = $token[0].'.'.$token[1];
        $sign = base64_decode($token[2]);
        $hash = hash_hmac('sha256', $tokenString, self::$jwtKey);
        if($hash == $sign ){
            return true;
        }
        return false;
    }
    public static function getJwtPayload(): array
    {
        $token = $GLOBALS['request']->getAuthorizationData('Bearer');
        $payloadArray = explode('.', $token, 3);
        $data = base64_decode($payloadArray[1]);
        return json_decode($data, true);
    }

    public static function getUserByJwt($validationOnly =false): bool|User|null {

        $token = $GLOBALS['request']->getAuthorizationData('Bearer');

        if (empty($token)) {
            return false;
        }

        if(self::isValidJwt($token)){
            if($validationOnly) {
                return true;
        }else{
            $jwtData = self::getJwtPayload();
            return User::findOneByColumn('nickname', $jwtData['name']);
            }

        }else{
            return $validationOnly ? false : null;
        }
    }


    public static function getUserRoleByJwt($userId): ?string
    {
        $token = $GLOBALS['request']->getAuthorizationData('Bearer');
        if (empty($token)) {
            return null;
        }
        if(self::isValidJwt($token)){
            return getJwtPayload()['role'];
        }
        return null;
    }

}