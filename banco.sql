create database reforco;
use reforco;

create table disponibilidade (
id int auto_increment primary key,
professor varchar(120),
data_atendimento date,
hora_inicio time,
hora_fim time,
ativo boolean default true
);

create table agendamentos (
id int auto_increment primary key,
aluno varchar(120) not null,
professor varchar(120) not null,
data_agendamento date not null,
horario time not null,
status varchar(20) default 'agendado'
);