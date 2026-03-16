use mysql;
alter user 'root'@'localhost' identified by 'FjeClot26@';
create user 'administrador'@'localhost' identified by 'FjeClot26#';
create database empresa;
use empresa;
grant all privileges on empresa.* to 'administrador'@'localhost';
