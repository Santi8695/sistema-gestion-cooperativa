create database if not exists proyecto_PLP_Tech;
use proyecto_PLP_Tech;

create table usuario (
  usr_id int not null auto_increment,
  usr_ci varchar(8) unique not null,
  usr_nombre varchar(100) not null,
  usr_apellido varchar(100) not null,
  usr_nac date not null,
  usr_email varchar(100) unique not null, 
  usr_pass varchar(255) not null,
  usr_estado enum ('Pendiente', 'Aceptado', 'Rechazado') default 'Pendiente' not null,
  usr_tel varchar(9) not null,
  usr_puedeTrabajar boolean default true not null,
  usr_fechaSolicitud date default (current_date) not null, 
  imagen varchar(100) null,
  usr_comprobanteHabitacion varchar(1000) not null,
  primary key (usr_id)
);

create table access_token (
    token CHAR(32) NOT NULL,
    id_usuario INT(11) NOT NULL,
    fecha_creado DATETIME NOT NULL DEFAULT NOW(),
    fecha_vencimiento DATETIME NOT NULL DEFAULT (NOW() + INTERVAL 12 HOUR),
    PRIMARY KEY (token),
    FOREIGN KEY (id_usuario) REFERENCES usuario(usr_id) ON DELETE CASCADE
);

create table socio (
  usr_id int not null,
  soc_fechaRegistro date not null,
  primary key (usr_id),
  foreign key (usr_id) references usuario(usr_id)
);

create table administrador (
  usr_id int not null,
  adm_esAdminActivo boolean default true not null,
  primary key (usr_id),
  foreign key (usr_id) references usuario(usr_id)
);

create table asamblea (
asamblea_id int not null auto_increment,
asamblea_fecha date not null, 
asamblea_acta blob not null, 
asamblea_descripcion varchar (255) not null, 
asamblea_tema varchar (64) not null,
primary key (asamblea_id)
);

create table gestiona (
usr_id int not null, 
asamblea_id int not null,
primary key (usr_id, asamblea_id),
foreign key (usr_id) references administrador (usr_id),
foreign key (asamblea_id) references asamblea (asamblea_id)
);

create table tarea (
tarea_id int not null auto_increment,
tarea_desc varchar (255) not null, 
tarea_cantidadHorasTrabajadas double not null,
tarea_fecha date not null, 
tarea_estado enum ('Revision','Aceptado','Rechazado') default 'Revision' not null,
usr_id int not null,
primary key (tarea_id),
foreign key (usr_id) references usuario(usr_id)
);

create table trabajo (
  tarea_id int not null,
  tra_tipo enum ('Mantenimiento','Limpieza','Seguridad','Otros') default 'Mantenimiento' not null,
  primary key (tarea_id),
  foreign key (tarea_id) references tarea(tarea_id)
);

create table justificadas (
  tarea_id int not null,
  jus_certificado varchar(100) not null,
  jus_validoHasta date default null,
  primary key (tarea_id),
  foreign key (tarea_id) references tarea(tarea_id)
);

create table sancion (
san_id int not null auto_increment,
san_desc varchar (255) not null, 
san_severidad enum ('Leve','Significante','Severa') default 'Leve' not null,
usr_id int not null,
primary key (san_id),
foreign key (usr_id) references usuario(usr_id)
);

create table unidadHabitacional (
uni_id int not null auto_increment, 
uni_estado enum ('Libre', 'Ocupado') default 'Libre' not null,
uni_tipo enum ('Casa', 'Departamento') default 'Casa' not null,
uni_bloque varchar (12) not null, 
uni_numero int not null,
uni_aceptaIntegrantes boolean not null, 
uni_capacidad int not null,
primary key (uni_id)
);

create table asigna (
uni_id int not null,
usr_id int unique not null,
fechaAsignacion date not null,
primary key (uni_id),
foreign key (uni_id) references unidadHabitacional(uni_id),
foreign key (usr_id) references usuario(usr_id)
);

create table pago (
pago_id int not null auto_increment, 
pago_cuota int not null, 
pago_fechaInicial date not null,
pago_fechaFinal date not null,
pago_desc varchar(255) not null,
pago_tipo enum ('Cuota','Recargo') default 'Cuota' not null,
primary key(pago_id)
);

create table realiza (
uni_id int not null,
pago_id int not null,
pago_fechaRealizacion date null,
pago_comprobante varchar(100) null, 
pago_estado enum ('Realizado','No Realizado','Atrasado', 'Revision') default 'No Realizado' not null, 
primary key(uni_id, pago_id),
foreign key(uni_id) references unidadHabitacional (uni_id),
foreign key(pago_id) references pago (pago_id)
);

select * from usuario;
select * from access_token;
select * from socio;
select * from administrador;
select * from asamblea;
select * from gestiona;
select * from tarea;
select * from trabajo;
select * from justificadas;
select * from sancion;
select * from unidadHabitacional;
select * from asigna;
select * from pago;
select * from realiza;

drop table realiza;
drop table pago;
drop table asigna;
drop table unidadHabitacional;
drop table pagoInicial;
drop table asigna;
drop table sancion;
drop table justificadas;
drop table trabajo;
drop table tarea;
drop table gestiona;
drop table asamblea;
drop table administrador;
drop table socio;
drop table access_token;
drop table usuario;

update usuario set usr_estado='pendiente' where usr_id>=1;
select u.usr_id, u.usr_nombre, u.usr_apellido, uh.uni_id, uh.uni_bloque, uh.uni_numero, u.usr_estado from usuario u inner join asigna a on u.usr_id=a.usr_id inner join unidadHabitacional uh on a.uni_id=uh.uni_id;

select tr.tra_tipo, t.tarea_desc, t.tarea_fecha, t.tarea_cantidadHorasTrabajadas from trabajo tr inner join tarea t on tr.tarea_id=t.tarea_id inner join usuario u on t.usr_id=u.usr_id where u.usr_id=1;
SELECT uni_tipo, uni_bloque, uni_numero FROM unidadHabitacional WHERE uni_estado='Libre' OR uni_aceptaIntegrantes=1;

select * from pago p inner join realiza r on p.pago_id=r.pago_id;