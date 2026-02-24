<footer class="py-4 mt-auto">

  <div class="container mx-auto px-4 mt-6 flex flex-col xl:flex-row xl:justify-between items-center text-sm text-center xl:text-left space-y-2 xl:space-y-0">
    
    <a class="italic text-gray-600 hover:text-orange-600 dark:text-gray-400 dark:hover:text-[#ff8100] transition-colors" href="https://isglobal.org">
      <img src="public/brand-logos/simple-light.png" alt="Footer Logo" class="h-14 dark:hidden">
      <img src="public/brand-logos/simple-dark.png" alt="Footer Logo" class="h-14 hidden dark:inline">
    </a>
    
    <div class="flex flex-col xl:flex-row items-center space-y-2 xl:space-y-0 xl:space-x-3">
      <a 
        href="https://www.isglobal.org/en/legal-warning" 
        class="text-gray-800 font-light hover:text-orange-600 dark:text-gray-400 dark:hover:text-[#ff8100] transition-colors"
        id="legal_note"  
      >
        <span data-i18n="legal">Legal Note</span>
      </a>

      <span class="hidden xl:inline text-gray-400 dark:text-gray-500">•</span>
      
      <a 
        href="index.php?action=cookie-policy" 
        class="text-gray-800 font-light hover:text-orange-600 dark:text-gray-400 dark:hover:text-[#ff8100] transition-colors">
        <span data-i18n="cookies">Cookie Policy</span>
      </a>

      <span class="hidden xl:inline text-gray-400 dark:text-gray-500">•</span>
      
      <a 
        href="https://www.isglobal.org/en/privacy-policy" 
        class="text-gray-800 font-light hover:text-orange-600 dark:text-gray-400 dark:hover:text-[#ff8100] transition-colors"
        id="privacy_policy"
      >
        <span data-i18n="privacy">Privacy Policy</span>
      </a>

      <p class="text-xs text-[#ff8100]">
        v<?= APP_VERSION ?>
      </p>

    </div>
    
  </div>

</footer>