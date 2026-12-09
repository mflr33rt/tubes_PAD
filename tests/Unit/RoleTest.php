<?php

use App\Enums\Role;

it('memberi admin semua hak akses', function () {
    foreach (Role::PERMISSIONS as $permission) {
        expect(Role::Admin->can($permission))->toBeTrue();
    }
});

it('membatasi auditor hanya pada hak lihat', function () {
    foreach (Role::Auditor->permissions() as $permission) {
        expect($permission)->toEndWith('.view');
    }
    expect(Role::Auditor->can('masterdata.manage'))->toBeFalse();
});
