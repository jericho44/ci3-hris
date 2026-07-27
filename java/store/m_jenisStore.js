/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */


var m_jenisRecord = Ext.data.Record.create([
            'kodejenis',
            'namajenis'
        ]);
        var m_jenis_xmlstore = new Ext.data.Store({
            proxy : new Ext.data.HttpProxy ({
                url: 'maincontroller'//?formmode=READ&tableoperation=READ_ALL_ROW&formid='+pformid
            }),
            baseParams:{                
                tablename:'m_jenis',
                tableoperation:'READ_ALL_ROW'                
          },
          //url: 'maincontroller?formmode=READ&tableoperation=READ_ALL_ROW&formid='+pformid,
          reader: new Ext.data.XmlReader({
            record:'row',
            idPath:'kodejenis'
          }, m_jenisRecord),
          autoLoad: false
        });
  
var SqlCustom_getJenisjasa = {
  get_selectCmbByJenis: function(){
      return "SELECT * FROM M_JENIS";
  }
};

var arrayJenisJasaRecord = ['KODEJENIS,NAMAJENIS']

var get_jenisJasaRecord = Ext.data.Record.create(arrayJenisJasaRecord);

function get_jenisjasa(formMode,sqlString,pautoload){
  var params ;
  if(formMode =='READ') {
    params ={
        tablename:'M_JENIS',
        tableoperation:'READ_ALL_ROW',
        sql:sqlString
    };
  }

  var autoload;
  if (typeof pautoload == "undefined"){
      autoload = true;
  }else{
      autoload = pautoload;
  }
  var m_jenisStore = new Ext.data.Store({
          proxy : new Ext.data.HttpProxy ({
                url: 'maincontroller'
          }),
          baseParams:params,
          //url:'',
          reader: new Ext.data.XmlReader({
            record:'row'//,idPath:'id'
          }, get_jenisJasaRecord),
          autoLoad: autoload
   });
   return m_jenisStore;
}