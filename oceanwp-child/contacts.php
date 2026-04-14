<?php
/*
 * Template name: Шаблон Контакты
 */
get_header(); ?>
<?php do_action('ocean_before_content_wrap'); ?>
<div id="content-wrap" class="container clr">
	<div id="primary" class="content-area clr">
		<div id="content" class="site-content clr">
			<article class="single-page-article clr">
				<div class="entry clr" itemprop="text">
					<?php //the_content(); ?>
					<div id="contacts">
						<div class="half-marr">
							<ul class="contact">
								<li>
									<span>
										<i aria-hidden="true" class="fas fa-briefcase"></i>
									</span>
									<span><span class="violet">Офис</span><br>г. Москва, Дмитровское Шоссе 153</span>
								</li>
								<li>
									<span>
										<i aria-hidden="true" class="fas fa-home"></i>
									</span>
									<span><span class="violet">Склад</span><br>г. Долгопрудный, Лихачевский проезд 4,
										строение 1, офис 112</span>
								</li>
								<li>
									<span>
										<i aria-hidden="true" class="fas fa-phone-square"></i>
									</span>
									<span><span class="violet">Телефоны</span><br>
										<a href="tel:+74957884952" class="callibri_phone">+7 (495) 788-49-52</a><br>
										<span class="callibri_phone1"><a href="https://wa.me/79778467059" class="bb">+7
												(977) 846-70-59</a>
											<a style="font-size: 21px;" href="https://wa.me/79778467059" rel="nofollow"
												target=_blank><img style="margin-top: -4px;"
													src="/wp-content/uploads/2019/09/whatsapp.svg" class="skip-lazy"
													width="30"></a></span>
									</span>
								</li>
								<li class="callibri_phone1">
									<span>
										<i aria-hidden="true" class="fas fa-envelope"></i>
									</span>
									<span><span class="violet">e-mail</span><br><a
											href="mailto:info@skazochniysvet.ru">info@skazochniysvet.ru</a></span>
								</li>
								<li>
									<span>
										<i aria-hidden="true" class="far fa-clock"></i>
									</span>
									<span><span class="violet">Режим работы</span><br>Офис пн–пт с 9 до 18
										часов<br>Прием заявок по телефону ежедневно с 9 до 20 часов<br>Прием заявок
										через сайт круглосуточно</span>
								</li>
								<li>
									<span>
										<i aria-hidden="true" class="fas fa-bookmark"></i>
									</span>
									<span><span class="violet">Об организации</span><br>ИП Уланов М.С. / ОГРНИП
										318500700032981</span>
								</li>
							</ul>
						</div>
						<div class="half-marr">
							<script type="text/javascript" charset="utf-8" async
								src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Af374abf821ad5065632bef6a575c966b77743fd1d93913649a8fb8a5c9753725&amp;width=100%&amp;height=400&amp;lang=ru_RU&amp;scroll=true"></script>
						</div>
						<div class="hole-marr">
							<h5>Если у вас есть вопросы, напишите нам сообщение, и мы обязательно ответим!</h5>
							<ul>
								<li>
									<a class="spu-open-10066"><button type="submit">Задать вопрос</button></a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</article>
		</div>
	</div><!-- #primary -->
	<?php do_action('ocean_after_primary'); ?>
</div><!-- #content-wrap -->
<?php do_action('ocean_after_content_wrap'); ?>
<?php get_footer(); ?>