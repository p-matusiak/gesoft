from pathlib import Path
import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
from matplotlib.patches import FancyBboxPatch, FancyArrowPatch
plt.rcParams.update({'font.family':['DejaVu Sans','Arial','sans-serif'],'font.size':11,'svg.fonttype':'none','axes.spines.top':False,'axes.spines.right':False,'axes.edgecolor':'#d1d5db','text.color':'#111827','axes.labelcolor':'#4b5563','xtick.color':'#4b5563','ytick.color':'#4b5563','figure.facecolor':'white','axes.facecolor':'white'})
out=Path(__file__).resolve().parents[1] / 'public/technologie/laravel';
out.mkdir(parents=True,exist_ok=True);
red='#d7241b';dark='#334155'
fig,ax=plt.subplots(figsize=(12,6));x=[10,50,100];ax.plot(x,[11,51,101],color=red,marker='o',lw=3,label='N+1: 1 + N zapytań');ax.plot(x,[2,2,2],color=dark,marker='s',lw=3,label='Eager loading: 2 zapytania');ax.set(xlabel='Liczba zamówień na liście',ylabel='Liczba zapytań SQL',xticks=x,ylim=(0,116));ax.grid(axis='y',alpha=.15);ax.legend(loc='upper left',frameon=False)
for n in x:ax.annotate(str(n+1),(n,n+1),xytext=(0,9),textcoords='offset points',ha='center',color=red,fontweight='bold')
ax.annotate('2 zapytania dla tej jednej relacji',(100,2),xytext=(-235,25),textcoords='offset points',color=dark,arrowprops={'arrowstyle':'->','color':dark})
fig.tight_layout(pad=3);fig.savefig(out/'queries.svg');plt.close(fig)
fig,ax=plt.subplots(figsize=(12,6));ax.barh([1,0],[2200,200],height=.36,color=dark,label='Etap obsługi HTTP');ax.barh([0],[2000],left=[200],height=.36,color=red,label='Praca zadania w tle');ax.set(yticks=[1,0],yticklabels=['Wariant synchroniczny','Zadanie w kolejce'],xlabel='Czas w przykładzie (ms)',xlim=(0,2450),ylim=(-.6,1.6));ax.set_xticks([0,200,1000,2000,2200]);ax.grid(axis='x',alpha=.15);ax.text(1100,1,'2200 ms',va='center',ha='center',color='white',weight='bold');ax.text(1200,0,'2000 ms pracy w tle',va='center',ha='center',color='white',weight='bold');ax.annotate('Odpowiedź po 200 ms',(200,.18),xytext=(350,.5),arrowprops={'arrowstyle':'->','color':dark},color=dark);ax.legend(loc='upper right',frameon=False);fig.tight_layout(pad=3);fig.savefig(out/'queue.svg');plt.close(fig)
fig,ax=plt.subplots(figsize=(12,6));ax.set_xlim(0,12);ax.set_ylim(0,6);ax.axis('off')
def node(x,y,w,h,title,sub,color=dark):
 ax.add_patch(FancyBboxPatch((x,y),w,h,boxstyle='round,pad=0.12,rounding_size=0.12',facecolor='#f9fafb',edgecolor='#d1d5db',linewidth=1.2));ax.text(x+w/2,y+h*.65,title,ha='center',va='center',weight='bold',color=color,fontsize=11);ax.text(x+w/2,y+h*.29,sub,ha='center',va='center',fontsize=9,color='#64748b')
def arrow(a,b):ax.add_patch(FancyArrowPatch(a,b,arrowstyle='-|>',mutation_scale=15,color='#94a3b8',linewidth=1.5))
node(.3,3.8,2.3,1.2,'Klient','WWW / Android');node(3,3.8,2.3,1.2,'Routing i middleware','Trasa, sesja, limity');node(5.7,3.8,2.3,1.2,'Wejście i dostęp','Walidacja, Policies');node(8.4,3.8,3.1,1.2,'Operacja biznesowa','Przypadek użycia',red)
for a,b in [((2.72,4.4),(2.9,4.4)),((5.42,4.4),(5.6,4.4)),((8.12,4.4),(8.3,4.4))]:arrow(a,b)
node(8.4,1.5,3.1,1.2,'Dane','Eloquent / baza SQL');arrow((9.95,3.65),(9.95,2.82));node(4.5,1.5,3.1,1.2,'Kolejka','Praca poza żądaniem',red);arrow((8.25,3.8),(6.1,2.85));node(.3,1.5,3.1,1.2,'Usługi zewnętrzne','Integracje i komunikaty');arrow((4.35,2.1),(3.55,2.1));ax.text(6,.55,'Schemat koncepcyjny: zakres i kolejność zależą od konkretnego procesu.',ha='center',fontsize=10,color='#64748b');fig.tight_layout(pad=1);fig.savefig(out/'architecture.svg');plt.close(fig)
print('Generated three standalone SVG figures')
