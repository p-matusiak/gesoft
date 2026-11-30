from pathlib import Path
import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
from matplotlib.patches import FancyBboxPatch, FancyArrowPatch
from matplotlib.ticker import FixedLocator, FixedFormatter
plt.rcParams.update({'font.family':['DejaVu Sans','Arial','sans-serif'],'font.size':11,'svg.fonttype':'none','axes.spines.top':False,'axes.spines.right':False,'axes.edgecolor':'#d1d5db','text.color':'#111827','axes.labelcolor':'#4b5563','xtick.color':'#4b5563','ytick.color':'#4b5563','figure.facecolor':'white','axes.facecolor':'white'})
out=Path(__file__).resolve().parents[1]/'public/technologie/vue-primevue';out.mkdir(parents=True,exist_ok=True)
red='#d7241b';dark='#334155'
fig,ax=plt.subplots(figsize=(12,6));x=[100,1000,10000];y=[n*6 for n in x]
ax.plot(x,y,marker='o',color=red,lw=3,label='Pełna lista: 6 × liczba rekordów');ax.plot(x,[180]*3,marker='s',color=dark,lw=3,label='Okno 30 wierszy: 180 komórek')
ax.set_xscale('log');ax.set_yscale('log');ax.xaxis.set_major_locator(FixedLocator(x));ax.xaxis.set_major_formatter(FixedFormatter(['100','1000','10 000']));ax.yaxis.set_major_locator(FixedLocator([180,600,6000,60000]));ax.yaxis.set_major_formatter(FixedFormatter(['180','600','6000','60 000']));ax.minorticks_off();ax.set(xlabel='Rekordy w zbiorze (skala logarytmiczna)',ylabel='Komórki danych (skala logarytmiczna)',ylim=(100,150000));ax.grid(alpha=.15)
for n,yy in zip(x,y):ax.annotate(f'{yy:,}'.replace(',',' '),(n,yy),xytext=(0,10),textcoords='offset points',ha='center',color=red,weight='bold')
ax.legend(frameon=False,loc='upper left');fig.tight_layout(pad=3);fig.savefig(out/'virtualization.svg');plt.close(fig)
fig,ax=plt.subplots(figsize=(12,6));x=[1000,10000,100000];y=[n*500/1000000 for n in x]
ax.plot(x,y,marker='o',color=red,lw=3,label='Pobranie całego zbioru');ax.plot(x,[.025]*3,marker='s',color=dark,lw=3,label='Pobranie jednej strony: 50 rekordów');ax.set_xscale('log');ax.set_yscale('log');ax.xaxis.set_major_locator(FixedLocator(x));ax.xaxis.set_major_formatter(FixedFormatter(['1000','10 000','100 000']));ax.yaxis.set_major_locator(FixedLocator([.025,.5,5,50]));ax.yaxis.set_major_formatter(FixedFormatter(['0,025','0,5','5','50']));ax.minorticks_off();ax.set(xlabel='Rekordy w zbiorze (skala logarytmiczna)',ylabel='Dane w pojedynczej odpowiedzi (MB)',ylim=(.012,140));ax.grid(alpha=.15)
for n,yy in zip(x,y):ax.annotate(str(yy).replace('.',',' )+' MB',(n,yy),xytext=(0,10),textcoords='offset points',ha='center',color=red,weight='bold')
ax.legend(frameon=False,loc='upper left');fig.tight_layout(pad=3);fig.savefig(out/'payload.svg');plt.close(fig)
fig,ax=plt.subplots(figsize=(12,6));ax.set_xlim(0,12);ax.set_ylim(0,6);ax.axis('off')
def node(x,y,title,sub):
 ax.add_patch(FancyBboxPatch((x,y),3.1,1.2,boxstyle='round,pad=0.12,rounding_size=0.12',facecolor='#f9fafb',edgecolor='#d1d5db',linewidth=1.2));ax.text(x+1.55,y+.78,title,ha='center',weight='bold',color=dark,fontsize=11);ax.text(x+1.55,y+.32,sub,ha='center',fontsize=9,color='#64748b')
def arrow(a,b):ax.add_patch(FancyArrowPatch(a,b,arrowstyle='-|>',mutation_scale=15,color=red,linewidth=1.5))
node(.3,3.8,'Widok Vue','Nawigacja i kontekst');node(4.4,3.8,'PrimeVue','Kontrolki i zdarzenia');node(8.5,3.8,'Logika i stan','Composables / Pinia');node(8.5,1.5,'API backendu','Żądania i odpowiedzi');node(4.4,1.5,'Logika biznesowa','Uprawnienia i walidacja');node(.3,1.5,'Baza danych','Trwały zapis')
for a,b in [((3.52,4.4),(4.25,4.4)),((7.62,4.4),(8.35,4.4)),((10.05,3.65),(10.05,2.85)),((8.35,2.1),(7.62,2.1)),((4.25,2.1),(3.52,2.1))]:arrow(a,b)
ax.text(6,.55,'Schemat projektu: podział odpowiedzialności zależy od procesu aplikacji.',ha='center',fontsize=10,color='#64748b');fig.tight_layout(pad=1);fig.savefig(out/'architecture.svg');plt.close(fig)
print('Generated Vue and PrimeVue figures')
