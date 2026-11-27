<footer class="site-footer">
  <div class="theme-switcher" id="theme-switcher" hidden>
    <label for="site-theme">Vzhled</label>
    <select id="site-theme">
      <option value="paper">Papír</option>
      <option value="minecraft">Kostičky · Minecraft</option>
    </select>
  </div>
  <div class="site-footer-row">
    <p><?= htmlspecialchars($footerSummary ?? 'Školní pomůcky', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p>Vlastním tempem. S chutí přijít věcem na kloub.</p>
  </div>
  <div class="site-footer-row">
    <p><a href="https://github.com/Cooper-Dale/skola-regionaliste-cz">Zrcadlo zdrojového kódu na GitHubu</a></p>
    <p class="site-footer-dedication">pro Radku s láskou Cooper 2026</p>
  </div>
</footer>
