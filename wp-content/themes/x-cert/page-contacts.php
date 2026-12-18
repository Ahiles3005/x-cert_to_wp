<?php
/*
Template Name: Страница контакты
*/

?>
<?php get_header(); ?>
<div class="container-12">
    <div class="grid-12">
        <div id="main" class="main clearfix">

            <!-- Page content -->
            <div id="content" class="content content-main ">
                <header id="content-header" class="content-header">


                    <!-- Page title -->
                    <h2 id="page-title" class="title page-title">Контактная информация</h2>

                </header>

                <!-- Page content -->
                <div class="region region-content">

                    <div id="block-system-main" class="block-system-main block block-system block-even">
                        <!-- Block title -->

                        <!-- Block content -->
                        <div class="content block-content clearfix">
                            <div class="panel-flexible panels-flexible-11 clearfix" id="page-contacts">
                                <div class="panel-flexible-inside panels-flexible-11-inside">
                                    <div class="panels-flexible-row panels-flexible-row-11-main-row panels-flexible-row-first clearfix pannel-map">
                                        <div class="inside panels-flexible-row-inside panels-flexible-row-11-main-row-inside panels-flexible-row-inside-first clearfix">
                                            <div class="panels-flexible-region panels-flexible-region-11-center panels-flexible-region-first panels-flexible-region-last">
                                                <div class="inside panels-flexible-region-inside panels-flexible-region-11-center-inside panels-flexible-region-inside-first panels-flexible-region-inside-last">
                                                    <div class="panel-pane pane-custom pane-1">

                                                        <h2 class="pane-title">
                                                            Схема проезда </h2>


                                                        <div class="pane-content">
                                                            <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Ad365439a37ecf253476ef0abcee76c4169b2e3f3350d4e98edf5ddd17b281497&amp;source=constructor"
                                                                    width="100%" height="400" frameborder="0"></iframe>
                                                        </div>


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panels-flexible-row panels-flexible-row-11-1 panels-flexible-row-last clearfix ">
                                        <div class="inside panels-flexible-row-inside panels-flexible-row-11-1-inside panels-flexible-row-inside-last clearfix">
                                            <div class="panels-flexible-region panels-flexible-region-11-contacts panels-flexible-region-first panels-flexible-region-last ">
                                                <div class="inside panels-flexible-region-inside panels-flexible-region-11-contacts-inside panels-flexible-region-inside-first panels-flexible-region-inside-last">
                                                    <div class="panel-pane pane-custom pane-2 col-1-3">

                                                        <h2 class="pane-title">
                                                            Контактная информация </h2>


                                                        <div class="pane-content">
                                                            <h6>Орган по сертификации<br/>
                                                                ООО «Икс-Серт» (RA.RU.11АД11)<br/>
                                                                Руководитель ОС: Хромова А.Н.</h6>
                                                            <p>
                                                                Москва, Добролюбова пр.,<br/>
                                                                д. 3 стр. 3, комнаты 27, 28, 29<br/>
                                                                Телефон: +7(495) 255-15-22<br/>
                                                                Факс: +7(495) 255-15-22, доб. 0<br/>
                                                                E-mail: info@икссерт.рф<br/>
                                                                ИНН: 7715994667 <br/>
                                                                КПП: 771501001<br/>
                                                                Юридический адрес: 127254, город Москва, пр-д
                                                                Добролюбова, д. 3 стр. 3 </p>
                                                        </div>


                                                    </div>
                                                    <div class="panel-separator"></div>
                                                    <div class="panel-pane col-2-3 col-last">

                                                        <h2 class="pane-title">
                                                            Напишите нам </h2>


                                                        <div class="pane-content">
                                                            <div id="form-message" class="form-message"></div>
                                                            <form class=" contact-form" action="/send.php" method="post"
                                                                  id="contact-site-form" accept-charset="UTF-8">
                                                            <?php if (function_exists('xcert_contact_form_fields')) {
                                                                xcert_contact_form_fields();
                                                                xcert_contact_form_honeypot();
                                                            } ?>
                                                                <div>
                                                                    <div class="form-item form-type-textfield form-item-name">
                                                                        <label class="element-invisible"
                                                                               for="edit-name">Ваше имя <span
                                                                                    class="form-required"
                                                                                    title="Это поле обязательно для заполнения.">*</span></label>
                                                                        <input placeholder="Название" type="text"
                                                                               id="edit-name" name="name" value=""
                                                                               size="60" maxlength="255"
                                                                               class="form-text required" required>
                                                                    </div>
                                                                    <div class="form-item form-type-textfield form-item-mail">
                                                                        <label class="element-invisible"
                                                                               for="edit-mail">Ваш email-адрес <span
                                                                                    class="form-required"
                                                                                    title="Это поле обязательно для заполнения.">*</span></label>
                                                                        <input placeholder="E-mail" type="text"
                                                                               id="edit-mail" name="mail" value=""
                                                                               size="60" maxlength="255"
                                                                               class="form-text required" required>
                                                                    </div>
                                                                    <div class="form-item form-type-textfield form-item-subject">
                                                                        <label class="element-invisible"
                                                                               for="edit-subject">Тема <span
                                                                                    class="form-required"
                                                                                    title="Это поле обязательно для заполнения.">*</span></label>
                                                                        <input placeholder="Тема" type="text"
                                                                               id="edit-subject" name="subject" value=""
                                                                               size="60" maxlength="255"
                                                                               class="form-text required" required>
                                                                    </div>
                                                                    <div class="form-item form-type-textarea form-item-message">
                                                                        <label class="element-invisible"
                                                                               for="edit-message">Сообщение <span
                                                                                    class="form-required"
                                                                                    title="Это поле обязательно для заполнения.">*</span></label>
                                                                        <div class="form-textarea-wrapper resizable"><textarea
                                                                                    placeholder="Сообщение"
                                                                                    id="edit-message"
                                                                                    name="message" cols="60"
                                                                                    rows="5"
                                                                                    class="form-textarea required"
                                                                                    required></textarea>
                                                                        </div>
                                                                    </div>

                                                                    <div class="form-item form-type-checkbox form-item-agree">
                                                                        <input type="checkbox" id="edit-agree"
                                                                               name="agree" value="1"
                                                                               class="form-checkbox required" required>
                                                                        <label class="option" for="edit-agree">Я
                                                                            согласен на <a href="/?q=policy-privacy">сбор
                                                                                и обработку
                                                                                персональных данных</a> <span
                                                                                    class="form-required"
                                                                                    title="Это поле обязательно для заполнения.">*</span></label>

                                                                    </div>
                                                                    <input class="form-button" type="reset"
                                                                           value="Очистить">
                                                                    <div class="form-actions form-wrapper"
                                                                         id="edit-actions"><input type="submit"
                                                                                                  id="edit-submit"
                                                                                                  name="op"
                                                                                                  value="Отправить сообщение"
                                                                                                  class="form-submit">
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php get_footer(); ?>