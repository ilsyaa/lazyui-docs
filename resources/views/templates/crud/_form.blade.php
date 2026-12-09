<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <x-lazy::input name="name" label="Name" :value="old('name', $user?->name)" required />
    </div>

    <x-lazy::input name="email" type="email" label="Email" :value="old('email', $user?->email)" required />

    <x-lazy::number-input name="salary" label="Salary" :value="old('salary', $user?->salary ?? 65000)" required />

    <x-lazy::input name="role" label="Role" :value="old('role', $user?->role ?? 'Member')" required />

    <x-lazy::input name="status" label="Status" :value="old('status', $user?->status ?? 'active')" required />
</div>
