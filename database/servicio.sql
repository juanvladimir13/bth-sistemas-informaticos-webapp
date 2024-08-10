create table cliente
(
    id               serial primary key,
    nombres          varchar(30) not null,
    apellidos        varchar(30) not null,
    celular_personal varchar(8)  not null,
    celular_empresa  varchar(8),
    empresa          varchar(25)
)

create table servicio
(
    id                serial primary key,
    nombre            varchar(70)  not null,
    descripcion       varchar(200) not null,
    precio_aproximado int          not null,
    tiempo_entrega    int          not null
)

create table proforma
(
    id           serial primary key,
    fecha        date not null default CURRENT_DATE,
    fecha_valida date not null default CURRENT_DATE + INTERVAL '1 month',
    cliente_id   int  not null
)

create table detalle_proforma
(
    id          serial primary key,
    proforma_id int not null,
    servicio_id int not null,
    foreign key (proforma_id) references proforma (id),
    foreign key (servicio_id) references servicio (id)
)
