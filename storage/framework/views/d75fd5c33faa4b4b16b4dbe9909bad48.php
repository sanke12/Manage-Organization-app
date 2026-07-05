<?php ($organization = $organization ?? null); ?>

<div class="mb-3">
    <label for="name" class="form-label">Organization Name <span class="text-danger">*</span></label>
    <input id="name" type="text" name="name" class="form-control"
           value="<?php echo e(old('name', $organization->name ?? '')); ?>" required autofocus>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" class="form-control"
               value="<?php echo e(old('email', $organization->email ?? '')); ?>">
    </div>

    <div class="col-md-6 mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input id="phone" type="text" name="phone" class="form-control"
               value="<?php echo e(old('phone', $organization->phone ?? '')); ?>">
    </div>
</div>

<div class="mb-3">
    <label for="address" class="form-label">Address</label>
    <input id="address" type="text" name="address" class="form-control"
           value="<?php echo e(old('address', $organization->address ?? '')); ?>">
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="3" class="form-control"><?php echo e(old('description', $organization->description ?? '')); ?></textarea>
</div>
<?php /**PATH C:\Users\shubh\manage_organization-app\resources\views/organizations/_form.blade.php ENDPATH**/ ?>