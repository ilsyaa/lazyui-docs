<div class="space-y-4">
    <x-lazy::input name="name" label="Name" :value="old('name', $user?->name)" required />

    <x-lazy::input name="email" type="email" label="Email" :value="old('email', $user?->email)" required />

    <x-lazy::input name="role" label="Role" :value="old('role', $user?->role ?? 'Member')" required />

    <x-lazy::input name="status" label="Status" :value="old('status', $user?->status ?? 'active')" required />

    <x-lazy::number-input name="salary" label="Salary" :value="old('salary', $user?->salary ?? 65000)" required />
</div>
