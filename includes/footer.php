</main>

<!-- Pop up umum (pesan, maintenance, dll.) -->
<div class="modal-overlay" id="popup" onclick="closePopup()">
  <div class="modal-box" onclick="event.stopPropagation()">
    <p id="popup-text"></p>
    <button class="btn" onclick="closePopup()">OK</button>
  </div>
</div>

<?php if (!empty($_SESSION['flash_done'])):
  $fd = $_SESSION['flash_done'];
  unset($_SESSION['flash_done']); ?>
<!-- Pop up selesai: dibuat langsung oleh PHP, tidak bergantung pada JavaScript/CSS eksternal -->
<div id="donePopup" style="position:fixed;top:0;left:0;right:0;bottom:0;z-index:9999;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,.5)">
  <div style="background:#fff;border-radius:10px;padding:24px;width:90%;max-width:380px;text-align:center;font-family:Arial,sans-serif">
    <div style="width:64px;height:64px;border-radius:50%;margin:0 auto 12px;background:#0b9b5a;color:#fff;font-size:34px;line-height:64px">&#10003;</div>
    <h3 style="margin:0 0 14px"><?= htmlspecialchars($fd['title']) ?></h3>
    <div style="text-align:left;background:#f4f4f4;border-radius:8px;padding:6px 14px;margin-bottom:16px">
      <?php foreach ($fd['rows'] as $r): ?>
        <div style="display:flex;justify-content:space-between;gap:14px;padding:8px 0;border-bottom:1px solid #ddd;font-size:13px">
          <span><?= htmlspecialchars($r[0]) ?></span>
          <b style="text-align:right"><?= htmlspecialchars($r[1]) ?></b>
        </div>
      <?php endforeach; ?>
    </div>
    <button type="button" class="btn" onclick="document.getElementById('donePopup').remove()">OK</button>
  </div>
</div>
<?php endif; ?>

<script src="assets/js/app.js"></script>
</body>
</html>