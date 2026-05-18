<?php


	Class PanelModel{
		private $db;

		public function __construct($config){
			$this->db = new Database($config);
		}


        public function estadisticas()
        {
            $this->db->query("SELECT * FROM V_SKY_UtilizacionFisica");

            return $this->db->resultSet();
        }
        public function monedas()
        {
            $date = date('Ymd');
            $this->db->query("select * from ValorMonedas where Fecha = $date");
            return $this->db->resultSet();
        }
     


}
