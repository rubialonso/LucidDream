<?php
    function banner($claseBanner, $contenidoBanner) {
        $claseBanner    = htmlspecialchars($claseBanner);
        $contenidoBanner = htmlspecialchars($contenidoBanner);

        return <<<HTML
        <section class="{$claseBanner}">

            <div class="content-banner">
                <h1>{$contenidoBanner}</h1>
            </div>

        </section>
        HTML;
    }
?>
