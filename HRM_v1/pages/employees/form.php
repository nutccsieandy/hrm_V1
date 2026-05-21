<?php
$depts = $pdo->query("SELECT * FROM departments ORDER BY id")->fetchAll();
?>
<div class="row g-3">
  <div class="col-md-4">
    <label class="form-label">員工編號</label>
    <input type="text" name="employee_no" class="form-control" value="<?= htmlspecialchars($data['employee_no'] ?? '') ?>" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">姓名</label>
    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name'] ?? '') ?>" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">性別</label>
    <select name="gender" class="form-select">
      <?php foreach (['男','女','其他'] as $g): ?>
        <option value="<?= $g ?>" <?= (($data['gender'] ?? '') === $g) ? 'selected' : '' ?>><?= $g ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email'] ?? '') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">電話</label>
    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($data['phone'] ?? '') ?>">
  </div>
  <div class="col-md-4">
    <label class="form-label">部門</label>
    <select name="department_id" class="form-select">
      <option value="">請選擇</option>
      <?php foreach ($depts as $dept): ?>
        <option value="<?= $dept['id'] ?>" <?= (($data['department_id'] ?? '') == $dept['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($dept['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label">職稱</label>
    <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($data['position'] ?? '') ?>">
  </div>
  <div class="col-md-4">
    <label class="form-label">到職日</label>
    <input type="date" name="hire_date" class="form-control" value="<?= htmlspecialchars($data['hire_date'] ?? '') ?>">
  </div>
  <div class="col-md-4">
    <label class="form-label">狀態</label>
    <select name="status" class="form-select">
      <?php foreach (['在職','離職','留職停薪'] as $s): ?>
        <option value="<?= $s ?>" <?= (($data['status'] ?? '在職') === $s) ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</div>
<div class="mt-4">
  <button class="btn btn-primary" style="background:#1f4e79;border-color:#1f4e79;">儲存</button>
  <a href="index.php" class="btn btn-outline-secondary">返回</a>
</div>
