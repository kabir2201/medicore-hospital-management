// Live date
var now = new Date();
document.getElementById('pg-sub').textContent = 'City General Hospital \u00b7 ' + now.toLocaleDateString('en-PK',{weekday:'long',year:'numeric',month:'long',day:'numeric'});

// Bar chart - weekly
var days=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
var vals=[18,24,15,31,28,22,19];
var cols=['var(--teal)','var(--blue)','var(--teal)','var(--rose)','var(--amber)','var(--blue)','var(--green)'];
var max=Math.max.apply(null,vals);
var bc=document.getElementById('bar-chart');
bc.innerHTML='';
days.forEach(function(d,i){
  var pct=Math.round(vals[i]/max*100);
  bc.innerHTML+='<div class="bar-wrap"><div class="bar-outer"><div class="bar-inner" style="height:'+pct+'%;background:'+cols[i]+'"></div></div><div class="bar-day">'+d+'</div></div>';
});

// Monthly chart
var months=['Jan','Feb','Mar','Apr','May','Jun'];
var mvals=[210,195,240,228,255,248];
var mmax=Math.max.apply(null,mvals);
var mc=document.getElementById('monthly-chart');
mc.innerHTML='';
months.forEach(function(m,i){
  var pct=Math.round(mvals[i]/mmax*100);
  mc.innerHTML+='<div class="bar-wrap"><div class="bar-outer"><div class="bar-inner" style="height:'+pct+'%;background:var(--blue)"></div></div><div class="bar-day">'+m+'</div></div>';
});

// Page titles
var titles={
  dashboard:'Overview',patients:'Patients',register:'Register Patient',
  doctors:'Doctors',appointments:'Appointments',analytics:'Analytics',inventory:'Inventory'
};

// Navigation
function goPage(id, btn){
  document.querySelectorAll('.page').forEach(function(p){p.classList.remove('active')});
  document.querySelectorAll('.nav-btn').forEach(function(b){b.classList.remove('active')});
  var pg=document.getElementById('page-'+id);
  if(pg) pg.classList.add('active');
  if(btn) btn.classList.add('active');
  document.getElementById('pg-title').textContent = titles[id]||id;
}

// Patient counter
var ptCount=248;
var ptIdCounter=5;

// Register patient
function doRegister(){
  var name=document.getElementById('r-name').value.trim();
  var age=document.getElementById('r-age').value.trim();
  var gender=document.getElementById('r-gender').value;
  var phone=document.getElementById('r-phone').value.trim();
  var doctorVal=document.getElementById('r-doctor').value;
  var admtype=document.getElementById('r-admtype').value;

  // Hide alerts
  document.getElementById('reg-ok').style.display='none';
  document.getElementById('reg-err').style.display='none';

  // Validate
  var errs=[];
  if(!name) errs.push('Full name');
  if(!age||isNaN(age)||+age<1||+age>120) errs.push('Valid age');
  if(!gender) errs.push('Gender');
  if(!phone) errs.push('Phone');
  if(!doctorVal) errs.push('Doctor');
  if(!admtype) errs.push('Admission type');

  if(errs.length){
    document.getElementById('reg-err-msg').textContent='Required: '+errs.join(', ');
    document.getElementById('reg-err').style.display='flex';
    return;
  }

  var parts=doctorVal.split('|');
  var docName=parts[0];
  var ward=parts[1]||'General';
  var blood=document.getElementById('r-blood').value||'—';
  var father=document.getElementById('r-father').value||'—';

  ptCount++;
  ptIdCounter++;
  var pid=String(ptIdCounter).padStart(3,'0');

  // Add to patients table
  var statusBadge='<span class="badge badge-new">New</span>';
  var ptRow='<tr data-status="New"><td style="color:var(--text3)">'+pid+'</td><td>'+name+'</td><td>'+age+'</td><td>'+gender+'</td><td>'+phone+'</td><td>'+docName+'</td><td>'+ward+'</td><td>'+blood+'</td><td>'+admtype+'</td><td>'+statusBadge+'</td></tr>';
  document.getElementById('pt-tbody').insertAdjacentHTML('afterbegin',ptRow);

  // Add to dashboard table
  var dashRow='<tr><td>'+name+', '+age+'</td><td>'+docName+'</td><td>'+ward+'</td><td>'+statusBadge+'</td></tr>';
  document.getElementById('dash-tbody').insertAdjacentHTML('afterbegin',dashRow);

  // Update stats
  document.getElementById('stat-total').textContent=ptCount;
  document.getElementById('pt-badge').textContent=ptCount;

  // Show success
  document.getElementById('reg-ok').style.display='flex';
  setTimeout(function(){document.getElementById('reg-ok').style.display='none';},4500);
  clearReg();
}

function clearReg(){
  ['r-name','r-father','r-age','r-cnic','r-phone','r-emerg','r-addr','r-notes'].forEach(function(id){
    var el=document.getElementById(id); if(el) el.value='';
  });
  ['r-gender','r-blood','r-doctor','r-admtype'].forEach(function(id){
    var el=document.getElementById(id); if(el) el.selectedIndex=0;
  });
}

// Search & filter patients
function searchPt(){
  var q=document.getElementById('pt-search').value.toLowerCase();
  var f=document.getElementById('pt-filter').value;
  document.querySelectorAll('#pt-tbody tr').forEach(function(row){
    var txt=row.textContent.toLowerCase();
    var status=row.getAttribute('data-status')||'';
    var matchQ=!q||txt.includes(q);
    var matchF=!f||status===f;
    row.style.display=(matchQ&&matchF)?'':'none';
  });
}
