<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

use App\Observers\BranchesObserver;
use App\Models\Branches;

use App\Observers\UserObserver;
use App\Models\User;

use App\Observers\ClientsObserver;
use App\Models\Clients;

use App\Observers\AccountTreeObserver;
use App\Models\AccountTree;

use App\Observers\EntryObserver;
use App\Models\Entry;

use App\Observers\ExpensesTypesObserver;
use App\Models\ExpensesTypes;

use App\Observers\PartnerObserver;
use App\Models\Partner;

use App\Observers\SafesBanksObserver;
use App\Models\SafesBanks;

use App\Observers\SupplierObserver;
use App\Models\Supplier;

use App\Observers\CategoryObserver;
use App\Models\Category;

use App\Observers\PurchaseProductObserver;
use App\Models\PurchaseProduct;

use App\Observers\ProductObserver;
use App\Models\Product;

use App\Observers\PurchaseObserver;
use App\Models\Purchase;

use App\Observers\PurchasePaymentsObserver;
use App\Models\PurchasePayments;

use App\Observers\InvoiceObserver;
use App\Models\Invoice;
use App\Observers\InvoiceProductObserver;
use App\Models\InvoiceProduct;
use App\Observers\InvoicePaymentsObserver;
use App\Models\InvoicePayments;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
        AccountTree::observe(AccountTreeObserver::class);
        User::observe(UserObserver::class);
        Entry::observe(EntryObserver::class);
        ExpensesTypes::observe(ExpensesTypesObserver::class);
        Partner::observe(PartnerObserver::class);
        SafesBanks::observe(SafesBanksObserver::class);
        Branches::observe(BranchesObserver::class);
        Category::observe(CategoryObserver::class);
        Product::observe(ProductObserver::class);
        Supplier::observe(SupplierObserver::class);
        Purchase::observe(PurchaseObserver::class);
        PurchasePayments::observe(PurchasePaymentsObserver::class);
        PurchaseProduct::observe(PurchaseProductObserver::class);
        Clients::observe(ClientsObserver::class);
        Invoice::observe(InvoiceObserver::class);
        InvoiceProduct::observe(InvoiceProductObserver::class);
        InvoicePayments::observe(InvoicePaymentsObserver::class);
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
