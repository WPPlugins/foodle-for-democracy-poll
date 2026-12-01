(() => {
  'use strict';
  // Resolve CSS colours through the browser's sRGB canvas conversion.
  const colourCanvas=document.createElement('canvas');colourCanvas.width=colourCanvas.height=1;
  const colourContext=colourCanvas.getContext('2d',{willReadFrequently:true});
  function rgba(value){
    colourContext.clearRect(0,0,1,1);colourContext.fillStyle='#000';colourContext.fillStyle=value;
    colourContext.fillRect(0,0,1,1);return Array.from(colourContext.getImageData(0,0,1,1).data);
  }
  function over(top,bottom){const a=top[3]/255;return top.slice(0,3).map((c,i)=>Math.round(c*a+bottom[i]*(1-a)));}
  const hex=rgb=>rgb.map(c=>c.toString(16).padStart(2,'0')).join('').toUpperCase();
  function snapshot(source,target){
    const stack=[];for(let node=source;node;node=node.parentElement)stack.unshift(node);
    let background=[255,255,255];
    for(const node of stack)background=over(rgba(getComputedStyle(node).backgroundColor),background);
    const css=getComputedStyle(source),colour=over(rgba(css.color),background);
    target.dataset.xlsxBg=hex(background);target.dataset.xlsxFg=hex(colour);
    target.dataset.xlsxBold=String(css.fontWeight==='bold'||Number(css.fontWeight)>=600?1:0);
    let align=css.textAlign;
    if(align==='start')align=css.direction==='rtl'?'right':'left';
    if(align==='end')align=css.direction==='rtl'?'left':'right';
    target.dataset.xlsxAlign=['left','center','right','justify'].includes(align)?align:'left';
    target.dataset.xlsxVertical=({top:'top',middle:'center',bottom:'bottom'})[css.verticalAlign]||'top';
  }
  document.addEventListener('click',async event=>{
    const button=event.target.closest('[data-html-xlsx-table]');if(!button)return;
    event.preventDefault();if(button.disabled)return;
    const status=button.nextElementSibling;let objectUrl;
    button.disabled=true;if(status)status.textContent=MeinPluginHtmlXlsx.strings.exporting;
    try {
      const matches=document.querySelectorAll(button.dataset.htmlXlsxTable);
      if(matches.length!==1||matches[0].tagName!=='TABLE')throw new Error(MeinPluginHtmlXlsx.strings.selector);
      const original=matches[0],table=original.cloneNode(true);
      if(!['.',','].includes(table.dataset.xlsxDecimalSeparator))table.dataset.xlsxDecimalSeparator=MeinPluginHtmlXlsx.decimalSeparator||'.';
      const originals=original.querySelectorAll('th,td'),copies=table.querySelectorAll('th,td');
      const choice=button.closest('[data-html-xlsx-controls]')?.querySelector('[data-html-xlsx-formats]');
      const formatting=choice?choice.checked:button.dataset.htmlXlsxFormatting!=='0';
      table.dataset.xlsxFormatting=formatting?'1':'0';
      originals.forEach((cell,index)=>{
        const copy=copies[index];
        for(const name of ['bg','fg','bold','align','vertical'])copy.removeAttribute('data-xlsx-'+name);
        if(formatting)snapshot(cell,copy);
      });
      // No scripts, executable HTML or remote resources are needed for cell-text extraction.
      table.querySelectorAll('script,style,template,img,iframe,object,embed,link').forEach(node=>node.remove());
      const data=new FormData();data.set('action','mein_plugin_html_xlsx');data.set('_wpnonce',MeinPluginHtmlXlsx.nonce);
      data.set('tabelle',table.outerHTML);data.set('dateiname',button.dataset.htmlXlsxFilename||'table.xlsx');
      const controller=new AbortController(),timeout=setTimeout(()=>controller.abort(),60000);
      let response,blob;
      try {
        response=await fetch(MeinPluginHtmlXlsx.url,{method:'POST',body:data,credentials:'same-origin',signal:controller.signal});
        if(!response.ok||!response.headers.get('content-type')?.includes('spreadsheetml.sheet')){
          const text=await response.text(),doc=new DOMParser().parseFromString(text,'text/html');
          throw new Error(doc.body.textContent.trim().slice(0,400)||MeinPluginHtmlXlsx.strings.failed);
        }
        blob=await response.blob();
      } finally {clearTimeout(timeout);}
      objectUrl=URL.createObjectURL(blob);const link=document.createElement('a');
      link.href=objectUrl;link.download=button.dataset.htmlXlsxFilename||'table.xlsx';link.hidden=true;
      document.body.append(link);link.click();link.remove();if(status)status.textContent=MeinPluginHtmlXlsx.strings.created;
    } catch(error){if(status)status.textContent=error.name==='AbortError'?MeinPluginHtmlXlsx.strings.timeout:error.name==='SyntaxError'?MeinPluginHtmlXlsx.strings.selector:error.name==='TypeError'?MeinPluginHtmlXlsx.strings.network:error.message;}
    finally {button.disabled=false;if(objectUrl)setTimeout(()=>URL.revokeObjectURL(objectUrl),60000);}
  });
})();
