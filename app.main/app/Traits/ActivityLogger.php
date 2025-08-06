<?php

namespace App\Traits;

use App\Models\ActivityLog;
use App\Models\Role;

use Jaybizzle\LaravelCrawlerDetect\Facades\LaravelCrawlerDetect as Crawler;

/**
 * This Trait is responsible for logging activities made in the application
 *
 */
trait ActivityLogger
{
    /**
     * The attributes of the request
     *
     * @var array
     */
    private $attributes;

    /**
     * Determines if the request is authentication
     *
     * @var bool
     */
    private $isAuth;


    /**
     * Determines if the authentication failed or succeded
     *
     * @var bool
     */
    private $failedAuth;

    /**
     * Determines what kind of authentication process is taking place
     * e.g.: login, logout, password reset request, password reset
     * @var string
     */
    private $authType;

    /**
     * Set values in the attributes of the request made
     *
     * @return void
     */
    private function setAttributes()
    {
        $authCheck = auth()->check();
        $userType = 'guest';
        $userId = NULL;

        $requestMethod = request()->method();
        $isApiRequest = request()->expectsJson();

        if ($authCheck) {
            $user = auth()->user();
            $roleOnUser = $user->roleOnUser;
            $roleId = ($roleOnUser) ? $roleOnUser->role_id : NULL;
            $role = NULL;
            $userId = $user->id;
            $userType = 'Guest: No Role';
            if($roleId) {
                $role = Role::find($roleId);
                $userType = $role->name;
            }
        }

        if(!$authCheck && $this->isAuth)
            $this->failedAuth = true;
        
        if (Crawler::isCrawler())
            $userType = 'crawler';

        $description = ($this->isAuth) ? 
            $this->getAuthDescription($requestMethod) : 
            $this->getDescription($requestMethod, $isApiRequest);

        $payload = $this->getPayload($requestMethod);

        $this->attributes= [
            'user_id' => $userId,
            'description' => $description,
            'user_type' => $userType,
            'request' => ($isApiRequest) ? "API" : "Web",
            'route' => request()->fullUrl(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('user-agent'),
            'locale' => request()->header('accept-language'),
            'referer' => request()->header('referer'),
            'method_type' => $requestMethod,
            'payload' => $payload
        ];
    }

    /**
     * Sets the description of the request made
     *
     * @return string|NULL
     */
    private function getDescription(string $method, $apiRequest = false)
    {
        $request = ($apiRequest) ? request()->fullUrl() : request()->path();
        switch (strtolower($method)) {
            case 'get':
                return ($apiRequest) ? "API request: Got:: {$request}": "Viewed {$request}";
            case 'post':
                return ($apiRequest) ? "API request: Posted:: {$request}": "Created {$request}";
            case 'put':
            case 'patch':
                return ($apiRequest) ? "API request: Updated:: {$request}": "Updated {$request}";
            case 'delete':
                return ($apiRequest) ? "API request: Deleted:: {$request}": "Deleted {$request}";
            default:
                return NULL;
        }
    }

    /**
     * Sets the description of an authentication request made
     *
     * @return string|NULL
     */
    private function getAuthDescription(string $method)
    {
        $method = strtoupper($method);
        if($this->authType == "login"){
            $description = "{$method} :: Guest attempt to Login";
            if($this->failedAuth)
                $description = "{$description} -> Failed";
            else
                $description = "{$description} -> Success";
            return $description;
        }

        if($this->authType == "logout")
            return "{$method} :: User logging out"; 

        if($this->authType == "password reset request")
            return "{$method} :: User requesting a password reset";  

        if($this->authType == "password reset")
            return "{$method} :: User resetting password";  

        return NULL;
    }

    /**
     * gets the data sent with the request
     *
     * @return string|NULL
     */
    private function getPayload($method)
    {
        switch (strtolower($method)) {
            case 'get':
            case 'delete':
                return NULL;
            case 'post':
            case 'put':
            case 'patch':
                $payload = request()->all();
                unset($payload['_token']);
                unset($payload['_method']);

                if($this->isAuth && ($this->authType == 'login' || $this->authType == 'password reset')){
                    unset($payload['password']);
                    unset($payload['password_confirmation']);
                }

                return json_encode($payload);
            default:
                return NULL;
        }
    }

    /**
     * logs the activity
     *
     * @return void
     */
    public function logActivity($isAuth = false, $authType = NULL)
    {
        # Setting properties
        $this->isAuth = $isAuth;
        $this->failedAuth = false;
        $this->authType = $authType;

        # Setting request attributes
        $this->setAttributes();

        ActivityLog::create($this->attributes);
    }
}