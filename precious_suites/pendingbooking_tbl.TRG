TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER delete_on_decline\nAFTER UPDATE ON pendingbooking_tbl\nFOR EACH ROW\nBEGIN\n    IF NEW.status = \'Declined\' THEN\n        DELETE FROM pendingbooking_tbl WHERE user_id = NEW.user_id;\n    END IF;\nEND'
sql_modes=1098907648
definers='root@localhost'
client_cs_names='utf8mb4'
connection_cl_names='utf8mb4_unicode_ci'
db_cl_names='utf8mb4_general_ci'
created=1734233100552262
