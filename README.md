# Laravel Wallet Management System

A robust wallet transaction ledger system built with Laravel, featuring instant money deposits, peer-to-peer transfers, withdrawals, dynamic UI styling via Bootstrap, and automated notification processing.

---

## 🚀 Key Features

-   **Wallet Ledger Actions**: Native routines handling safe deposits, multi-user money transfers, and balance withdrawals.
-   **Service Architecture Pattern**: All financial processing and database mutations are abstracted into isolated, testable Service layers.
-   **Asynchronous Notifications**: Instant transaction receipts sent automatically via email using queued retries.
-   **Modern Bootstrap Framework UI**: Crisp, clean user input fields, contextual action buttons, and responsive input boundaries.

---

## 🏛️ System Architecture: Service Pattern

To preserve the _Single Responsibility Principle_ and ensure your controllers remain slim, this application encapsulates business criteria inside the **Service Pattern**.

### Workflow Highlights

1. **Controller Layer**: Inspects incoming HTTP payloads, extracts parameters, and offloads processing directly to the dedicated Wallet Service.
2. **Service Layer**: Manages transactional workflows, evaluates ledger bounds, locks record rows, and updates wallet states.
3. **Event Dispatcher**: Evaluates completion metrics, fires ledger tracking parameters, and queues alert triggers.

---

## 🔔 Transfer & Retries Notification System

Whenever a transfer occurs, the system initiates a notification containing transaction data.

### Core Resilience Configurations

-   **Automatic Queue Processing**: Built on top of the `ShouldQueue` contract framework to ensure transaction operations suffer no runtime latency degradation.
-   **Fault Tolerant Attempts (`$tries = 3`)**: Automatically retries processing the transaction alert three distinct times if external delivery channels (like Mail providers) experience an unexpected failure.
-   **Exponential Backoff**: Delays secondary delivery cycles to maximize delivery success rates.

---

## 📂 Core Interface Framework Files

This feature handles user interactions across three structured Bootstrap blade frames:

-   **`add.blade.php`**: Secure interface containing currency indicators and inputs to add or deposit money.
-   **`transfer.blade.php`**: Dynamic layout that locks to maximum balance values, featuring a drop-down selector to choose recipients.
-   **`withdraw.blade.php`**: Payout engine wrapped in warning alerts to safely debit the wallet balance.

All modules share a central styling layout file (`layouts/app.blade.php`) pulling stable style layers globally via CDN:

```html
<link
    href="https://jsdelivr.net"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous"
/>
```

---

## 🛠️ Execution Runtime

To handle the notification retry states asynchronously in the background, ensure your local queue pipeline processor is running:

```bash
php artisan queue:work
```
