
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

        <?=
                $this->headMeta()
                ->appendName('viewport', 'width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no')
                ->appendHttpEquiv('X-UA-Compatible', 'IE=edge')
                ->appendName('google-site-verification', 'HJIstSwme_NFLoaKgHcDiyGz0PDyOftGCEYcbn4pRoo')
                ->appendName('yandex-verification', 'b0e874673cb7452c')
                ->appendName('format-detection', 'telephone=no')
                ->appendName('author', 'Aleksandr Golovin')
        ?>

        <!-- Le styles -->
        <?=
                $this->headLink(['rel' => 'shortcut icon', 'type' => 'image/vnd.microsoft.icon', 'href' => $this->basePath() . 'favicon.ico'])
                ->prependStylesheet($this->basePath('css/main.css'))
                ->prependStylesheet($this->basePath('css/bootstrap-theme.min.css'))
                ->prependStylesheet($this->basePath('css/bootstrap.min.css'))
                //->prependStylesheet($this->basePath('css/fonts.css'))                
                //->prependStylesheet($this->basePath('css/font-awesome.css'))
                ->appendStylesheet($this->basePath('css/style.css'))
                ->appendStylesheet($this->basePath('css/vertical-xc.min.css'))
                ->appendStylesheet($this->basePath('css/responsive.css'))
                ->appendStylesheet($this->basePath('css/medprizvanie/styles.css'))
                ->appendStylesheet($this->basePath('css/medprizvanie/reset.css'))
        ?>

        <!-- Scripts -->
        <?=
                $this->headScript()
                ->prependFile($this->basePath('js/bootstrap.min.js'))
                //->prependFile($this->basePath('js/jquery-3.1.0.min.js'))
                ->appendFile($this->basePath('js/jquery.flexslider.min.js'))
                ->appendFile($this->basePath('js/main.js'))
                //->appendFile($this->basePath('js/isotope.pkgd.min.js'))
                //->appendFile($this->basePath('js/owl.carousel.min.js'))
                //->appendFile($this->basePath('js/jquery.parallax-1.1.3.js'))
                ->appendFile($this->basePath('js/appear.min.js'))
                ->appendFile($this->basePath('js/jquery.validate.min.js'))
                //->appendFile($this->basePath('js/jquery.fancybox.pack.js'))
        ?>