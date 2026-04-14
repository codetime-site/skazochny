 <?php
 /*
  * Template name: Шаблон крона
 */
 
if ( ! defined( 'ABSPATH' ) ) {
	die;
} 


/*
// получаем все задачи из базы данных
$cron_zadachi = get_option( 'cron' );
 
// можно использовать функции print_r() или var_dump() для вывода всех задач
echo '<pre>';
print_r( $cron_zadachi );
exit;
*/

update_option('cron', '');