<?php
/* Template Name: Page Contact */
get_header();
?>
<main id="page-contact">
    <!-- <div id="app"></div> -->

    <section class="header-content section-floral">
        <div class="container-header z-1">
            <?php
            $header = get_field('header_content');
            ?>
            <?= $header['titre'] ?>
            <a href="<?= $header['lien_1']['url'] ?>" class="button marron-button"><?= $header['lien_1']['title'] ?></a>
        </div>
        <img src="<?= get_template_directory_uri() ?>/assets/images/trèfle-marie-heuman-marron.png"
            alt="fleur décorative" class="absolute z-0 opacity-10">
    </section>
    <section class="section-floral decouverte">

       <!-- Début de widget en ligne Calendly -->
<div class="calendly-inline-widget" data-url="https://calendly.com/marieheuman/appeldecouverte?hide_event_type_details=1&hide_gdpr_banner=1&background_color=462620&text_color=fffdf3&primary_color=fffdf3" style="min-width:320px;height:700px;"></div>
<script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
<!-- Fin de widget en ligne Calendly -->

    </section>

    <?php $appel = get_field('contact_appel'); ?>
    <section class="section-rose appel">
        <div class="tag-home"><?= $appel['tag'] ?></div>
        <div class="content"><?= $appel['content'] ?></div>

        <div class="grid xl:grid-cols-3 gap-0 ">
            <?php foreach ($appel['cards'] as $card): ?>
                <div class="card"><?= $card ?></div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php $parcours = get_field('contact_parcours'); ?>
    <section class="section-floral parcours">
        <div class="tag-home"><?= $parcours['tag'] ?></div>
        <div class="content"><?= $parcours['content'] ?></div>

        <div class="accordions">
            <?php $i = 1;
            foreach ($parcours['liste'] as $accordion):
                $numero = str_pad($i, 2, "0", STR_PAD_LEFT); ?>
                <div class="flex items-start gap-6 py-8 accordion-content">
                    <details class="collapse " name="accordion-parcours">
                        <summary class="collapse-title mb-2 flex items-start justify-between gap-6">
                            <span class="index">
                                <?= $numero ?>
                            </span>
                            <div class="title">
                                <?= $accordion['titre'] ?>
                            </div>
                            <div class="block circle ml-auto"></div>

                        </summary>
                        <div class="collapse-content mt-4 ">
                            <?= $accordion['content'] ?>
                        </div>
                    </details>

                </div>
                <?php $i++; endforeach; ?>
        </div>
        <div class="mt-14 texte">
            <?= $parcours['texte'] ?>
        </div>
    </section>

    <?php $questions = get_field('contact_questions'); ?>
    <section class="section-floral questions grid xl:grid-cols-12">
        <div class="xl:col-span-6">
            <div class="tag-home"><?= $questions['tag'] ?></div>
            <div class="content"><?= $questions['content'] ?></div>
            <div class="accordions accordions-faq">
                <?php foreach ($questions['accordions'] as $accordion): ?>
                    <div class="flex items-start gap-6 py-8 accordion-content">
                        <div class="block circle"></div>
                        <details class="collapse " name="accordion-questions">
                            <summary class="collapse-title mb-2 items-center">
                                <div class="title">
                                    <?= $accordion['titre'] ?>
                                </div>
                            </summary>
                            <div class="collapse-content mt-4 ">
                                <?= $accordion['content'] ?>
                            </div>
                        </details>

                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="xl:col-span-5 xl:col-start-8">
            <img src="<?= $questions['image']['url'] ?>" alt="<?= $questions['image']['alt'] ?>"
                class="xl:w-full object-cover">
        </div>
    </section>

    <?php $canaux = get_field('contact_canaux'); ?>
    <section id="coordonnees" class="section-floral canaux">
        <div class="section-desert xl:p-20 px-10 py-20 max-w-[1000px] mx-auto">
            <div class="tag-home"><?= $canaux['tag'] ?></div>
            <div class="content"><?= $canaux['content'] ?></div>
            <div class="grid lg:grid-cols-2 gap-5 mx-auto mb-20 mt-14 email-tel">
                <div class="email"><?= $canaux['email'] ?></div>
                <div class="tel"><?= $canaux['tel'] ?></div>
            </div>
            <div class="texte text-center"><?= $canaux['texte'] ?></div>
        </div>
    </section>
</main>

<?php get_footer(); ?>