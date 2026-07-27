/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

function getForm_lrekapperincian(pformid,ptitle,formMode,pview,padd,pupdate,pdelete,pprint){
    var namaitem;var c=1;var d=1;
    var awal,awal2,akhir,akhir2;
    var tglStore=get_m_parameter("READ",SqlCustom_m_parameter.get_selectDefaultTanggal(),false);
    tglStore.on('load',function(){
                      
                  awal=tglStore.getAt(0).get('parvalue');
                  akhir=tglStore.getAt(0).get('partype');
                  tglAwal.setValue(awal);
                  tglAkhir.setValue(akhir);
    });
   tglStore.load();
   
    //item tidak mau di load darai Db
    // sehingga dibuat manual saja mengisi secara manual
    var arrayCmbItem = new Ext.data.ArrayStore({
                     id: 0,
                     fields: ['myId','displayText'],
                     data: [['RUANG','RUANG MEETING'],['LCD','LCD'],['LEMBUR','LEMBUR']]
                     });
    var cmb_item = new Ext.form.ComboBox({
                    hiddenName: 'comboitem',
                    mode: 'local',
                    width: 160,
                    store: arrayCmbItem,
                    displayField:'displayText',
                    valueField:'myId',
                    anchor:'95%',
                    triggerAction: "all",
                    //selectOnFocus:true,
                    editable:false,
                    disabled:true
    });
    
    var storeItem=get_jenisjasa("READ",SqlCustom_getJenisjasa.get_selectCmbByJenis(),false);
    storeItem.on('load',function(){
        var arrayColumns=[];        
        for (i = 0 ; i <storeItem.getCount() ;i++)
          {           
              arrayColumns[i] =[storeItem.getAt(i).get('KODEJENIS'),storeItem.getAt(i).get('NAMAJENIS')];
          }          
        arrayCmbItem.loadData( arrayColumns );   
    });
    storeItem.load();
   
    var tglAwal =new Ext.form.DateField({
                 itemId :'TglAwal',
                 name: 'TglAwal',
                 fieldLabel: 'Tanggal Awal',
                 format:'d-M-y',
                 editable:false,
                 width: 100
                 });
    var tglAkhir =new Ext.form.DateField({
                 itemId :'TglAkhir',
                 name: 'TglAkhir',
                 fieldLabel: 'Tanggal Awal',
                 format:'d-M-y',
                 editable:false,
                 width: 100
                 });             
    tglAwal.on('change',function(field, newValue, oldValue){
        awal=(newValue.getMonth()+1)+"/"+newValue.getDate()+"/"+newValue.getFullYear();  
        awal2 = newValue.getDate()+"-"+(newValue.getMonth()+1)+"-"+newValue.getFullYear(); 
    });   
    tglAkhir.on('change',function(field, newValue, oldValue){
        akhir=(newValue.getMonth()+1)+"/"+newValue.getDate()+"/"+newValue.getFullYear(); 
        akhir2 = newValue.getDate()+"-"+(newValue.getMonth()+1)+"-"+newValue.getFullYear(); 
    });  
    
    var btnPriview = new Ext.Button ({
              //xtype: 'button',
              text: 'Priview',
              itemId :'btn_priview',
              disabled : false
              });
    var rb_ItemSemua=new Ext.form.Radio({
        //xtype     : 'radio',
              name      : 'rdItemSemua',
              margin: '0 5 0 0',
              checked : true,
              width: 20,
              allowBlank: false
    });    
    rb_ItemSemua.on('check',function(a,b){
        if(b==true)
            {cmb_item.disable();
             c=1;}
        else
           {cmb_item.enable();c=0;}
    });
    var rb_ItemCustom=new Ext.form.Radio({
        //xtype     : 'radio',
              name      : 'rdItemSemua',
              margin: '0 5 0 0',
              width: 20,
              allowBlank: false
    });
    rb_ItemCustom.on('check',function(a,b){
        if(b==true)
            {cmb_item.enable();c=0;}
        else
            {cmb_item.disable();c=1;}
    });
    
    var arrayCbCostCenter = new Ext.data.ArrayStore({
                     id: 0,
                     fields: ['myId','displayText'],
                     data: [['WJC','WJC'],['RPA','RPA'],['BDY','Budi Daya'],['MnT','MUS & TDPA'],['%','Semua Cost Center']]
                     });
                     
    var cbCostCenter = new Ext.form.ComboBox({
        name : 'cbCostCenter',
        hiddenName: 'cbCostCenter',
        mode: 'local',
        width: 150,
        store: arrayCbCostCenter,
        displayField:'displayText',
        valueField:'myId',
        anchor:'95%',
        triggerAction: "all",
        //selectOnFocus:true,
        editable:false,
        disabled:false
    });

    var form_lrekapperincian = new Ext.FormPanel({
         url: 'maincontroller',
         region:'center',
         autoScroll: true,
         //tbar:[],
         frame: true,
         bodyStyle:'padding:5px 5px 0',
         //labelAlign: 'top',
         items: [{
               // xtype: 'fieldcontainer',
                fieldLabel: 'Date Range',
                combineErrors: true,
                msgTarget : 'side',
                layout: 'hbox',
                defaults: {
                    flex: 1,
                    hideLabel: false
                },
                items: [
                    tglAwal,
                    {
                        xtype     : 'label',
                        name      : 'lblItemSemua',
                        text      : '',
                        width: 10,
                        margin: '0 5 0 0',
                        allowBlank: false
                    },tglAkhir
                ]
            },{fieldLabel: 'Item',
                combineErrors: true,
                msgTarget : 'side',
                layout: 'hbox',
                defaults: {
                    flex: 1,
                    hideLabel: false
                },
                items: [rb_ItemSemua,
                    {
                        xtype     : 'label',
                        name      : 'lblItemSemua',
                        text      : 'Semua',
                        margin: '0 5 0 0',
                        width: 60,
                        allowBlank: false
                    },rb_ItemCustom,cmb_item
                ]},{fieldLabel: 'Cost Center',
                combineErrors: true,
                msgTarget : 'side',
                layout: 'hbox',
                defaults: {
                    flex: 1,
                    hideLabel: false
                },
                items: [cbCostCenter]},
            btnPriview,{
            itemId :'formid',
            xtype: 'hidden',
            name: 'formid',
            value:pformid
         },{
            itemId :'formmode',
            xtype: 'hidden',
            name: 'formmode',
            value:formMode
         }]
      });
    
    var cc1,cc2,cc3,cc4;
    btnPriview.on('click', function() {
    
        if (c==1)
            {namaitem='%%';}
        else if(c==0)
            {namaitem=cmb_item.getValue();}
         
        if(cbCostCenter.getValue()== 'WJC'){
            cc1 = '08%';
            cc2 = '09%';
            cc3 = '1';
            cc4 = 'PT WJC, Periode ' + awal2 +' s/d ' + akhir2;
            
        } else if(cbCostCenter.getValue()== 'RPA'){
            cc1 = '08%';
            cc2 = '08%';
            cc3 = '2';
            cc4 = 'PT RPA, Periode ' + awal2 +' s/d ' + akhir2; 
           
        }else if(cbCostCenter.getValue()=='BDY'){
            cc1 = '09%';
            cc2 = '09%';
            cc3 = '2';
            cc4 = 'PT BDY, Periode ' + awal2 +' s/d ' + akhir2;
            
        } else if(cbCostCenter.getValue()=='MnT'){
            cc1 = 'A11%';
            cc2 = 'C11%';
            cc3 = '2';
            cc4 = 'PT MUS dan TDPA, Periode ' + awal2 +' s/d ' + akhir2;
            
        }
        else if(cbCostCenter.getValue()=='%'){
            cc1 = '%';
            cc2 = '%';
            cc3 = '2';
            cc4 = 'Semua Cost Center, Periode ' + awal2 +' s/d ' + akhir2;
            
        }
      
      if (cc3 =='1'){
          var a = new  RequestReport ('maincontroller','PerincianPemakaianRuangTDS2');
          a.params.awal = awal;      
          a.params.akhir = akhir;
          a.params.item = namaitem;
          a.params.costcenter = cc1;
          a.params.coscenter2 = cc2;
          a.params.pt =cc4;
          window.open(a.url+'?'+Ext.urlEncode(a.params));
      }
      else if(cc3=='2'){
          var a = new  RequestReport ('maincontroller','PerincianPemakaianRuangTDS1');
          a.params.awal = awal;      
          a.params.akhir = akhir;
          a.params.item = namaitem;
          a.params.costcenter = cc1;
          a.params.coscenter2 = cc2;
          a.params.pt = cc4;
          window.open(a.url+'?'+Ext.urlEncode(a.params));
      }
              
       }); 
      return getTwoPanelVerticalBorderLayoout(form_lrekapperincian,null,ptitle,pformid);
}