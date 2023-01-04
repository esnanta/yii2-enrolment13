SET SQL_SAFE_UPDATES = 0;

DELETE FROM tx_theme_detail where theme_id = '3';

insert  into `tx_theme`(`id`,`title`,`description`,`verlock`,`create_time`,`update_time`,`create_by`,`update_by`) values 
(3,'Blog19','Unify V 1.9.6\r\nStart Code 200',1,1512226913,1512226962,1,1);


INSERT  INTO `tx_theme_detail`(`theme_id`,`title`,`token`,`content`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) VALUES 
(3,'Tentang JHI','200','VD6pJHgk7ikBhHW6gmW59mfrWLQhjpFx.png','Donec id elit y DESCRIPTION.',1512228835,1512229165,1,1,0);

