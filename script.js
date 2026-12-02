const menuToggle=document.getElementById("menuToggle");
const nav=document.getElementById("nav");
menuToggle.addEventListener("click",()=>{const open=nav.classList.toggle("open");menuToggle.setAttribute("aria-expanded",String(open));});
nav.querySelectorAll("a").forEach(a=>a.addEventListener("click",()=>{nav.classList.remove("open");menuToggle.setAttribute("aria-expanded","false");}));
document.getElementById("year").textContent=new Date().getFullYear();

let activeCategory="all";
let supabaseClient=null;
if(window.TATAMU_SUPABASE_URL && window.TATAMU_SUPABASE_ANON_KEY && window.supabase){
  supabaseClient=window.supabase.createClient(window.TATAMU_SUPABASE_URL,window.TATAMU_SUPABASE_ANON_KEY);
}

const fallbackItems=[
 {name:"Gelato Selection",category:"gelato",price:null,image:"https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=700&q=80"},
 {name:"Coffee Favourites",category:"coffee",price:null,image:"https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=700&q=80"},
 {name:"Refreshing Drinks",category:"drinks",price:null,image:"https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=700&q=80"},
 {name:"Comfort Food",category:"food",price:null,image:"https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=700&q=80"}
];
let menuItems=fallbackItems;
const rupiah=value=>new Intl.NumberFormat("id-ID",{style:"currency",currency:"IDR",maximumFractionDigits:0}).format(value);
function renderMenu(){
 const grid=document.getElementById("menuGrid");
 const shown=menuItems.filter(item=>activeCategory==="all"||item.category===activeCategory);
 grid.innerHTML=shown.map(item=>`<article class="menu-card"><div class="menu-card-image"><img src="${item.image||fallbackItems[0].image}" alt="${item.name}" loading="lazy"></div><div class="menu-card-info"><div><span class="menu-category">${String(item.category).replaceAll("_"," ").toUpperCase()}</span><h3>${item.name}</h3></div><span class="menu-price">${item.price?rupiah(item.price):"Hubungi kami"}</span></div></article>`).join("");
}
document.getElementById("menuFilters").addEventListener("click",event=>{
 const button=event.target.closest("button[data-category]");if(!button)return;
 activeCategory=button.dataset.category;
 document.querySelectorAll(".filter").forEach(el=>el.classList.toggle("active",el===button));
 renderMenu();
});
async function loadMenu(){
 if(!supabaseClient){renderMenu();return;}
 const {data,error}=await supabaseClient.from("menu_items").select("name,category,price,image_url").eq("is_available",true).order("sort_order");
 if(error){console.warn("Menu Supabase:",error.message);renderMenu();return;}
 if(data&&data.length){menuItems=data.map(row=>({name:row.name,category:row.category,price:row.price,image:row.image_url}));}
 renderMenu();
}
loadMenu();

document.getElementById("contactForm").addEventListener("submit",async event=>{
 event.preventDefault();
 const form=event.currentTarget;
 const status=document.getElementById("formStatus");
 const payload={name:form.name.value.trim(),email:form.email.value.trim()||null,message:form.message.value.trim()};
 if(!supabaseClient){status.textContent="Supabase belum dikonfigurasi. Silakan hubungi kami melalui WhatsApp.";return;}
 status.textContent="Mengirim pesan...";
 const {error}=await supabaseClient.from("contact_messages").insert(payload);
 if(error){status.textContent="Pesan belum terkirim. Coba lagi atau hubungi kami melalui WhatsApp.";console.error(error);return;}
 form.reset();status.textContent="Terima kasih! Pesan kamu berhasil dikirim.";
});
