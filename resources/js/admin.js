import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import Sortable from 'sortablejs';

window.Alpine = Alpine;
window.Chart = Chart;
window.Sortable = Sortable;
const imagePath = url => typeof url === "string" && (/^\/(?!\/)/.test(url) || /^https?:\/\//i.test(url)) && !url.includes("\\") ? url : "";
const listEditor = items => ({items:Array.isArray(items)?items:[], dragIndex:null, move(from,to){if(!Number.isInteger(from)||from<0||from>=this.items.length||to<0||to>=this.items.length||from===to)return; const item=this.items.splice(from,1)[0];this.items.splice(to,0,item);this.dragIndex=null;}});
Alpine.data("menuEditor", items => listEditor(items));
Alpine.data("galleryEditor", items => ({...listEditor(items),newUrl:"",library:"",error:"",safeImage:url=>imagePath(url),add(url){url=(url||"").trim();this.error="";if(!imagePath(url)){this.error="Geçerli bir görsel bağlantısı girin.";return;}if(!this.items.includes(url))this.items.push(url);}}));
function prepareFileInput(input){
  if(input.dataset.previewReady)return;input.dataset.previewReady="1";
  const zone=document.createElement("div");zone.className="border border-dashed border-[#E5E3DC] rounded-sm p-3 mt-2 bg-[#F5F4F0] text-xs text-[#666666]";zone.textContent="Dosyayı buraya sürükleyin veya yukarıdan seçin.";
  const preview=document.createElement("div");preview.className="flex flex-wrap gap-2 mt-2";zone.append(preview);input.after(zone);let objects=[];
  function render(){objects.forEach(URL.revokeObjectURL);objects=[];preview.replaceChildren();for(const file of input.files){const card=document.createElement("div");card.className="max-w-36 text-xs overflow-hidden";if(file.type.startsWith("image/")){const img=document.createElement("img");img.className="h-20 w-28 object-contain bg-white border border-[#E5E3DC] rounded-sm";const url=URL.createObjectURL(file);objects.push(url);img.src=url;img.alt=file.name;card.append(img);}const label=document.createElement("span");label.className="block truncate";label.textContent=file.name+" ("+Math.ceil(file.size/1024)+" KB)";card.append(label);preview.append(card);}}
  input.addEventListener("change",render);zone.addEventListener("dragover",e=>{e.preventDefault();zone.classList.add("border-[#C49A22]");});zone.addEventListener("dragleave",()=>zone.classList.remove("border-[#C49A22]"));zone.addEventListener("drop",e=>{e.preventDefault();zone.classList.remove("border-[#C49A22]");const files=[...e.dataTransfer.files];if(!files.length)return;const dt=new DataTransfer();(input.multiple?files:files.slice(0,1)).forEach(f=>dt.items.add(f));input.files=dt.files;input.dispatchEvent(new Event("change",{bubbles:true}));});
}
document.querySelectorAll('input[type="file"]').forEach(prepareFileInput);
document.querySelectorAll('input[name="image"], input[name="cover_image"]').forEach(input=>{const img=document.createElement("img");img.className="w-40 h-28 object-contain border border-[#E5E3DC] rounded-sm mt-2 bg-[#F5F4F0]";img.alt="Mevcut görsel";img.referrerPolicy="no-referrer";input.after(img);const refresh=()=>{const src=imagePath(input.value);img.hidden=!src;if(src)img.src=src;};input.addEventListener("change",refresh);refresh();});
Alpine.start();
