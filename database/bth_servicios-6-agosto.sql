--
-- PostgreSQL database dump
--

-- Dumped from database version 14.2 (Ubuntu 14.2-1.pgdg21.04+1)
-- Dumped by pg_dump version 14.2 (Ubuntu 14.2-1.pgdg21.04+1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: cliente; Type: TABLE; Schema: public; Owner: dtibth
--

CREATE TABLE public.cliente (
    id integer NOT NULL,
    nombres character varying(30) NOT NULL,
    apellidos character varying(30) NOT NULL,
    celular_personal character varying(8) NOT NULL,
    celular_empresa character varying(8),
    empresa character varying(25)
);


ALTER TABLE public.cliente OWNER TO dtibth;

--
-- Name: cliente_id_seq; Type: SEQUENCE; Schema: public; Owner: dtibth
--

CREATE SEQUENCE public.cliente_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.cliente_id_seq OWNER TO dtibth;

--
-- Name: cliente_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: dtibth
--

ALTER SEQUENCE public.cliente_id_seq OWNED BY public.cliente.id;


--
-- Name: detalle_proforma; Type: TABLE; Schema: public; Owner: dtibth
--

CREATE TABLE public.detalle_proforma (
    id integer NOT NULL,
    proforma_id integer NOT NULL,
    servicio_id integer NOT NULL
);


ALTER TABLE public.detalle_proforma OWNER TO dtibth;

--
-- Name: detalle_proforma_id_seq; Type: SEQUENCE; Schema: public; Owner: dtibth
--

CREATE SEQUENCE public.detalle_proforma_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.detalle_proforma_id_seq OWNER TO dtibth;

--
-- Name: detalle_proforma_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: dtibth
--

ALTER SEQUENCE public.detalle_proforma_id_seq OWNED BY public.detalle_proforma.id;


--
-- Name: proforma; Type: TABLE; Schema: public; Owner: dtibth
--

CREATE TABLE public.proforma (
    id integer NOT NULL,
    fecha date DEFAULT CURRENT_DATE NOT NULL,
    fecha_valida date DEFAULT (CURRENT_DATE + '1 mon'::interval) NOT NULL,
    cliente_id integer NOT NULL
);


ALTER TABLE public.proforma OWNER TO dtibth;

--
-- Name: proforma_id_seq; Type: SEQUENCE; Schema: public; Owner: dtibth
--

CREATE SEQUENCE public.proforma_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.proforma_id_seq OWNER TO dtibth;

--
-- Name: proforma_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: dtibth
--

ALTER SEQUENCE public.proforma_id_seq OWNED BY public.proforma.id;


--
-- Name: servicio; Type: TABLE; Schema: public; Owner: dtibth
--

CREATE TABLE public.servicio (
    id integer NOT NULL,
    nombre character varying(70) NOT NULL,
    descripcion character varying(200) NOT NULL,
    precio_aproximado integer NOT NULL,
    tiempo_entrega integer NOT NULL
);


ALTER TABLE public.servicio OWNER TO dtibth;

--
-- Name: servicio_id_seq; Type: SEQUENCE; Schema: public; Owner: dtibth
--

CREATE SEQUENCE public.servicio_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.servicio_id_seq OWNER TO dtibth;

--
-- Name: servicio_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: dtibth
--

ALTER SEQUENCE public.servicio_id_seq OWNED BY public.servicio.id;


--
-- Name: cliente id; Type: DEFAULT; Schema: public; Owner: dtibth
--

ALTER TABLE ONLY public.cliente ALTER COLUMN id SET DEFAULT nextval('public.cliente_id_seq'::regclass);


--
-- Name: detalle_proforma id; Type: DEFAULT; Schema: public; Owner: dtibth
--

ALTER TABLE ONLY public.detalle_proforma ALTER COLUMN id SET DEFAULT nextval('public.detalle_proforma_id_seq'::regclass);


--
-- Name: proforma id; Type: DEFAULT; Schema: public; Owner: dtibth
--

ALTER TABLE ONLY public.proforma ALTER COLUMN id SET DEFAULT nextval('public.proforma_id_seq'::regclass);


--
-- Name: servicio id; Type: DEFAULT; Schema: public; Owner: dtibth
--

ALTER TABLE ONLY public.servicio ALTER COLUMN id SET DEFAULT nextval('public.servicio_id_seq'::regclass);


--
-- Data for Name: cliente; Type: TABLE DATA; Schema: public; Owner: dtibth
--

COPY public.cliente (id, nombres, apellidos, celular_personal, celular_empresa, empresa) FROM stdin;
4	ESTEFANY ARANTXA	CHILIQUINGA CRUZ	63511837		
5	ESTEFANY ARANTXA	CHILIQUINGA CRUZ	63511837		
\.


--
-- Data for Name: detalle_proforma; Type: TABLE DATA; Schema: public; Owner: dtibth
--

COPY public.detalle_proforma (id, proforma_id, servicio_id) FROM stdin;
\.


--
-- Data for Name: proforma; Type: TABLE DATA; Schema: public; Owner: dtibth
--

COPY public.proforma (id, fecha, fecha_valida, cliente_id) FROM stdin;
1	2024-06-14	2024-07-14	1
2	2024-06-15	2024-07-15	2
3	2024-06-15	2024-07-15	3
4	2024-06-15	2024-07-15	4
5	2024-06-15	2024-07-15	5
\.


--
-- Data for Name: servicio; Type: TABLE DATA; Schema: public; Owner: dtibth
--

COPY public.servicio (id, nombre, descripcion, precio_aproximado, tiempo_entrega) FROM stdin;
2	Instalacion y actualizacion de software	Se brindan las actualizaciones para mejorar el funcionamiento y la seguridad del software, evitando vulnerabilidades.	100	1
1	Limpieza y diagnostico de computadores y perifericos	Limpieza de Hardware, para prevenir fallas mecanicas o electricas en los perifericos de la computadora(teclado, mousse, monitor, etc.)	60	1
3	Mantenimiento y reparacion de computadoras	Instalar, configurar y optimizar los sistemas operativos de computadoras personales.	500	1
4	Mantenimiento Preventivo, Correctivo	Incluye inspecciones regulares, lubricacion, limpieza, calibracion y reemplazo de componentes.	150	1
5	Diseno y Edicion grafica y audiovisual	Consta de edicion audiovisual o efectos especiales para contribuir a la difusion de mensajes, productos y servicios digitales.	200	1
6	Soporte tecnico presencial	Realizamos la revision del equipo informatico que se efectua en el lugar donde el mismo se halle.	250	1
7	Instalacion de sistemas operativos	Instalacion de Windows o actualiza las instalaciones existentes de Windows.	100	1
\.


--
-- Name: cliente_id_seq; Type: SEQUENCE SET; Schema: public; Owner: dtibth
--

SELECT pg_catalog.setval('public.cliente_id_seq', 5, true);


--
-- Name: detalle_proforma_id_seq; Type: SEQUENCE SET; Schema: public; Owner: dtibth
--

SELECT pg_catalog.setval('public.detalle_proforma_id_seq', 8, true);


--
-- Name: proforma_id_seq; Type: SEQUENCE SET; Schema: public; Owner: dtibth
--

SELECT pg_catalog.setval('public.proforma_id_seq', 5, true);


--
-- Name: servicio_id_seq; Type: SEQUENCE SET; Schema: public; Owner: dtibth
--

SELECT pg_catalog.setval('public.servicio_id_seq', 31, true);


--
-- Name: cliente cliente_pkey; Type: CONSTRAINT; Schema: public; Owner: dtibth
--

ALTER TABLE ONLY public.cliente
    ADD CONSTRAINT cliente_pkey PRIMARY KEY (id);


--
-- Name: detalle_proforma detalle_proforma_pkey; Type: CONSTRAINT; Schema: public; Owner: dtibth
--

ALTER TABLE ONLY public.detalle_proforma
    ADD CONSTRAINT detalle_proforma_pkey PRIMARY KEY (id);


--
-- Name: proforma proforma_pkey; Type: CONSTRAINT; Schema: public; Owner: dtibth
--

ALTER TABLE ONLY public.proforma
    ADD CONSTRAINT proforma_pkey PRIMARY KEY (id);


--
-- Name: servicio servicio_pkey; Type: CONSTRAINT; Schema: public; Owner: dtibth
--

ALTER TABLE ONLY public.servicio
    ADD CONSTRAINT servicio_pkey PRIMARY KEY (id);


--
-- Name: detalle_proforma detalle_proforma_proforma_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: dtibth
--

ALTER TABLE ONLY public.detalle_proforma
    ADD CONSTRAINT detalle_proforma_proforma_id_fkey FOREIGN KEY (proforma_id) REFERENCES public.proforma(id);


--
-- Name: detalle_proforma detalle_proforma_servicio_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: dtibth
--

ALTER TABLE ONLY public.detalle_proforma
    ADD CONSTRAINT detalle_proforma_servicio_id_fkey FOREIGN KEY (servicio_id) REFERENCES public.servicio(id);


--
-- PostgreSQL database dump complete
--

