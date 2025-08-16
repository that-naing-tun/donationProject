<?php

namespace App\Providers;

use Carbon\Carbon;
use App\Models\Role;
use App\Services\roles;
use App\Traits\HasMessage;
use App\Services\configFiles;
use App\Services\permissions;
use Laravel\Passport\Passport;
use App\Helper\CustomVariables;
use App\Observers\RoleObserver;
use App\Contracts\baseInterface;
use App\Contracts\roleInterface;
use App\Contracts\userInterface;
use App\Contracts\mediaInterface;
use App\Traits\HasCustomVariables;
use App\Contracts\charityInterface;
use App\Contracts\messageInterface;
use App\Contracts\campaignInterface;
use App\Contracts\categoryInterface;
use App\Repositories\baseRepository;
use App\Repositories\userRepository;

use Illuminate\Support\Facades\Gate;
use App\Repositories\mediaRepository;
use Illuminate\Filesystem\Filesystem;
use App\Repositories\charityRepository;
use App\Repositories\messageRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\campaignRepository;

use App\Repositories\categoryRepository;
use App\Repositories\permissionRepository;

class AppServiceProvider extends ServiceProvider
{
    // use HasCustomVariables,
    //     HasMessage;
    /**
     * Register any application services.
     */
    protected $permissionService;

    public function register(): void
    {
        $this->app->bind(baseInterface::class, baseRepository::class);
        $this->app->bind(roleInterface::class, roles::class);
        $this->app->bind(userInterface::class, userRepository::class);
        $this->app->bind(messageInterface::class, messageRepository::class);
        $this->app->bind(campaignInterface::class, campaignRepository::class);
        $this->app->bind(permissions::class, permissionRepository::class);
        $this->app->bind(categoryInterface::class, categoryRepository::class);
        $this->app->bind(charityInterface::class, charityRepository::class);
        $this->app->bind(mediaInterface::class, mediaRepository::class);

        // Register ConfigFileService to the service container
        $this->app->bind(configFiles::class, function ($app) {
            return new configFiles();
        });
        $this->app->singleton('files', function () {
            return new Filesystem;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        // info('AppServiceProvider booted');
        // dd($this->PERMISSIONS, $this->getMessage($this->UD_SUCC));
        Passport::enablePasswordGrant();
        Passport::tokensExpireIn(Carbon::now()->addMinutes(30));  // Set access token expiry to 30 minutes
        Passport::refreshTokensExpireIn(Carbon::now()->addDays(30));

        Role::observe(RoleObserver::class);
        //Passport::routes();
        // $this->permissionService = $this->app->make(permissions::class);
        // Dynamically define gates for each permission
        // $this->permissionService->all()->each(function ($permission) {
        //     Gate::define($permission->name, function ($user) use ($permission) {
        //         // Check if the user has the permission
        //         return $user->hasPermissionTo($permission->name);
        //     });
        // });
    }
}
