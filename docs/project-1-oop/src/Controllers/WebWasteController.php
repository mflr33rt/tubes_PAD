<?php
declare(strict_types=1);

/** Routes web form actions into the existing domain services and models. */
final class WebWasteController
{
    public function __construct(private WasteFactory $factory) {}

    /** @param array<string, mixed> $post
     *  @param array<string, mixed> $session
     *  @return array<string, mixed>
     */
    public function handle(array $post, array &$session, CampusWasteState $state): array
    {
        if (!isset($session['csrf']) || !is_string($session['csrf'])) {
            $session['csrf'] = bin2hex(random_bytes(32));
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $redirectTo = match ((string) ($post['action'] ?? '')) {
                'collect' => 'collections',
                'sort' => 'sorting',
                'transaction' => 'transactions',
                'waste' => 'categories',
                'logout' => 'login',
                default => 'dashboard',
            };
            try {
                if (!isset($post['csrf']) || !is_string($post['csrf'])
                    || !hash_equals($session['csrf'], $post['csrf'])) {
                    throw new RuntimeException('Sesi formulir tidak valid. Muat ulang halaman.');
                }

                $action = (string) ($post['action'] ?? '');
                if ($action === 'login') {
                    $token = $state->auth->login(trim((string) ($post['username'] ?? '')), (string) ($post['password'] ?? ''));
                    session_regenerate_id(true);
                    $session['auth_token'] = $token;
                    $session['flash'] = ['type' => 'success', 'message' => 'Login berhasil. Selamat datang!'];
                    return ['redirect' => true, 'redirectTo' => 'dashboard'];
                }

                $token = $session['auth_token'] ?? '';
                $user = is_string($token) ? $state->auth->getUserByToken($token) : null;
                if ($user === null) {
                    unset($session['auth_token']);
                    throw new RuntimeException('Silakan login terlebih dahulu.');
                }

                if ($action === 'logout') {
                    $state->auth->logout($token);
                    unset($session['auth_token']);
                    session_regenerate_id(true);
                    $session['flash'] = ['type' => 'success', 'message' => 'Anda berhasil keluar.'];
                    return ['redirect' => true, 'redirectTo' => 'login'];
                }

                if ($action === 'collect') {
                    $this->requireRole($user, [Role::ADMIN, Role::COLLECTOR]);
                    $source = $state->service->getSource(strtoupper(trim((string) ($post['source_id'] ?? ''))));
                    if ($source === null) {
                        throw new InvalidArgumentException('Sumber sampah tidak ditemukan.');
                    }
                    $weight = $this->positiveNumber($post['weight'] ?? null, 'Berat pengumpulan');
                    $process = new CollectionProcess($state->nextId('C'), $source, $state->tps, $weight);
                    $message = $state->service->run($process);
                    $session['flash'] = ['type' => 'success', 'message' => $message];
                } elseif ($action === 'sort') {
                    $this->requireRole($user, [Role::ADMIN, Role::SORTER]);
                    $recovered = $this->positiveNumber($post['recovered'] ?? null, 'Berat lolos pilah');
                    $rejected = $this->nonNegativeNumber($post['rejected'] ?? null, 'Berat reject');
                    $process = new SortingProcess($state->nextId('P'), $state->tps, $recovered, $rejected);
                    $message = $state->service->run($process);
                    $state->consumeCategorizedWeight($process->getTotalProcessedKg());
                    $session['flash'] = ['type' => 'success', 'message' => $message];
                } elseif ($action === 'transaction') {
                    $this->requireRole($user, [Role::ADMIN, Role::MANAGER]);
                    $material = trim((string) ($post['material'] ?? ''));
                    if ($material === '') {
                        throw new InvalidArgumentException('Nama material wajib diisi.');
                    }
                    $weight = $this->positiveNumber($post['weight'] ?? null, 'Berat transaksi');
                    $price = $this->nonNegativeNumber($post['unit_price'] ?? null, 'Harga per kg');
                    $transaction = new Transaction($state->nextId('T'), $state->vendor, $material, $weight, $price);
                    $state->service->addTransaction($transaction);
                    $session['flash'] = ['type' => 'success', 'message' => 'Transaksi tersimpan: ' . $transaction->getSummary()];
                } elseif ($action === 'waste') {
                    $this->requireRole($user, [Role::ADMIN, Role::COLLECTOR, Role::SORTER]);
                    $weight = $this->positiveNumber($post['weight'] ?? null, 'Berat sampah');
                    $waste = $this->factory->create((string) ($post['type'] ?? ''), $weight);
                    $state->registerWasteCategory($waste);
                    $session['flash'] = ['type' => 'success', 'message' => $waste->getCategoryName() . ' berhasil dicatat (' . number_format($weight, 2, ',', '.') . ' kg).'];
                } else {
                    throw new InvalidArgumentException('Aksi tidak dikenal.');
                }
            } catch (Throwable $e) {
                $session['flash'] = ['type' => 'error', 'message' => $e->getMessage()];
            }

            return ['redirect' => true, 'redirectTo' => $redirectTo];
        }

        $token = $session['auth_token'] ?? '';
        $user = is_string($token) ? $state->auth->getUserByToken($token) : null;
        $flash = $session['flash'] ?? null;
        unset($session['flash']);

        $requestedPage = $user === null ? 'login' : (string) ($_GET['page'] ?? 'dashboard');
        if ($user !== null && $requestedPage === 'login') {
            $requestedPage = 'dashboard';
        }
        $pageRoles = [
            'collections' => [Role::ADMIN, Role::COLLECTOR],
            'sorting' => [Role::ADMIN, Role::SORTER],
            'transactions' => [Role::ADMIN, Role::MANAGER],
            'categories' => [Role::ADMIN, Role::COLLECTOR, Role::SORTER],
            'reports' => [Role::ADMIN, Role::MANAGER, Role::AUDITOR],
        ];
        if (!in_array($requestedPage, ['login', 'dashboard', 'collections', 'sorting', 'transactions', 'categories', 'reports'], true)) {
            $requestedPage = 'dashboard';
        }
        if ($user !== null && isset($pageRoles[$requestedPage]) && !in_array($user->getRole(), $pageRoles[$requestedPage], true)) {
            $requestedPage = 'dashboard';
            $flash = ['type' => 'error', 'message' => 'Akses ke halaman tersebut tidak diizinkan untuk peran Anda.'];
        }

        return [
            'redirect' => false,
            'activePage' => $requestedPage,
            'user' => $user,
            'flash' => $flash,
            'wastes' => $state->service->getWastes(),
            'sources' => $state->service->getSources(),
            'collections' => $state->service->getCollections(),
            'sortings' => $state->service->getSortings(),
            'transactions' => $state->service->getTransactions(),
            'tps' => $state->tps,
            'uncategorizedKg' => $state->getUncategorizedWasteKg(),
            'totalCollected' => $state->service->getTotalCollectedKg(),
            'totalRecovered' => $state->service->getTotalRecoveredKg(),
            'totalRejected' => $state->service->getTotalRejectedKg(),
            'recoveryRate' => $state->service->getOverallRecoveryRate(),
            'diversionRate' => $state->service->getWasteDiversionRate(),
            'revenue' => $state->service->getTotalRevenue(),
        ];
    }

    private function requireRole(User $user, array $roles): void
    {
        if (!in_array($user->getRole(), $roles, true)) {
            throw new RuntimeException('Akses ditolak untuk peran ' . $user->getRole()->value . '.');
        }
    }

    private function positiveNumber(mixed $value, string $label): float
    {
        $normalized = str_replace(',', '.', trim((string) $value));
        if (!is_numeric($normalized) || (float) $normalized <= 0) {
            throw new InvalidArgumentException($label . ' harus berupa angka lebih besar dari 0.');
        }
        return (float) $normalized;
    }

    private function nonNegativeNumber(mixed $value, string $label): float
    {
        $normalized = str_replace(',', '.', trim((string) $value));
        if (!is_numeric($normalized) || (float) $normalized < 0) {
            throw new InvalidArgumentException($label . ' tidak boleh negatif.');
        }
        return (float) $normalized;
    }
}
