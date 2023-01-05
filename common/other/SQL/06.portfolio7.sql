SET SQL_SAFE_UPDATES = 0;

DELETE FROM tx_theme where id = '6';

insert  into `tx_theme`(`id`,`title`,`description`,`verlock`,`create_time`,`update_time`,`create_by`,`update_by`) values 
(6,'Portfolio7','Unify249 Start Code 500',0,1528814390,1528814622,1,1);



INSERT  INTO `tx_theme_detail`(`theme_id`,`title`,`token`,`content`,`description`,`create_time`,`update_time`,`create_by`,`update_by`,`verlock`) VALUES 
(6,'Logo Report 1','501','C6mkIWGmgP8KqvDMd0_HsosG82eNsDjQ.png','103 x 39 px',1528814574,1528815476,1,1,0),
(6,'Logo Report 2','502','E9de9-6ipBCbj6wFRTC-eDwnpVz3f2ij.png','85 x  32 px',1528815120,1528815468,1,1,0),
(6,'Report Deskripsi','503','E9de9-6ipBCbj6wFRTC-eDwnpVz3f2ij.png','85 x  32 px',1528815120,1528815468,1,1,0),

(6,'Breadcrumb Header','505','Branding work','DESC',1528817146,1530806756,1,1,0),

(6,'Portfolio Header','506','Branding work','DESC',1528817146,1530806756,1,1,0),
(6,'Portfolio Title','507','Package of the year','DESC',1528817146,1530806756,1,1,0),
(6,'Portfolio Caption','508','Words Words','DESC',1528817146,1530806756,1,1,0),

(6,'Blog Header','509','Our Latest News','DESC',1528817146,1530806756,1,1,0);

