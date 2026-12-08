<div class="space-y-4">
    <x-lazy::input
        name="name"
        label="Full name"
        placeholder="e.g. Alya Putri"
        :value="old('name', $user?->name ?? '')"
        required
    />

    <x-lazy::input
        name="email"
        type="email"
        label="Email address"
        placeholder="alya@company.com"
        :value="old('email', $user?->email ?? '')"
        required
    />

    <x-lazy::form.grid cols="2">
        <x-lazy::select
            name="department_id"
            label="Department"
            placeholder="Select department..."
            :options="$departments"
            :value="old('department_id', $user?->department_id ? (string) $user->department_id : null)"
        />
        <x-lazy::select
            name="role"
            label="Role"
            :options="$roles"
            :value="old('role', $user?->role ?? 'Engineer')"
            required
        />
    </x-lazy::form.grid>

    <x-lazy::form.grid cols="2">
        <x-lazy::number-input
            name="salary"
            label="Annual salary"
            prefix="$"
            :min="0"
            :step="1000"
            :value="old('salary', $user?->salary ?? 65000)"
            required
        />
        <x-lazy::select
            name="status"
            label="Status"
            :options="$statuses"
            :value="old('status', $user?->status ?? 'active')"
            required
        />
    </x-lazy::form.grid>

    <x-lazy::date-picker
        name="joined_at"
        label="Joined date"
        :value="old('joined_at', $user?->joined_at?->format('Y-m-d'))"
    />
</div>
