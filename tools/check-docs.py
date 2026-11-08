#!/usr/bin/env python3
"""Validate the self-contained source release and its documentation."""
from pathlib import Path
from html.parser import HTMLParser
from urllib.parse import urlsplit,unquote
import collections, hashlib, json, re, subprocess, sys, xml.etree.ElementTree as ET
import inventory
R=Path(__file__).resolve().parents[1]
errors=[];links=0
def require(ok,msg):
    if not ok:errors.append(msg)
class Tags(HTMLParser):
    def __init__(self):super().__init__();self.links=[];self.ids=[];self.depth=collections.Counter()
    def handle_starttag(self,tag,attrs):
        a=dict(attrs)
        if tag in ('a','img'):
            u=a.get('href' if tag=='a' else 'src')
            if u:self.links.append(u)
        if 'id' in a:self.ids.append(a['id'])
        if tag in ('details','table'):self.depth[tag]+=1
        if tag=='table':require(a.get('width')=='100%','HTML table lacks width="100%"')
    def handle_endtag(self,tag):
        if tag in ('details','table'):self.depth[tag]-=1;require(self.depth[tag]>=0,'Unbalanced '+tag)
def local_link(source,url):
    global links
    url=html_unescape(url.strip());u=urlsplit(url)
    if u.scheme or url.startswith('//'):return
    path=unquote(u.path)
    if not path:target=source
    else:target=(source.parent/path).resolve()
    require(target.is_relative_to(R),'Escaping local link: '+url)
    require(target.exists(),f'{source.relative_to(R)}: missing {url}')
    if target.exists() and u.fragment and target.suffix=='.md':
        body=target.read_text(encoding='utf-8')
        explicit=re.findall(r'\bid="([^"]+)"',body)
        headings=[re.sub(r'[^\w\- ]','',s.lower()).replace(' ','-') for s in re.findall(r'^#+\s+(.+)$',body,re.M)]
        require(unquote(u.fragment) in explicit+headings,f'Missing anchor: {url}')
    links+=1
def html_unescape(s):
    import html
    return html.unescape(s)
paths=inventory.files()
for p in paths:
    f=R/p
    if f.suffix.lower() not in inventory.BINARY:require(b'\r' not in f.read_bytes(),'Non-LF text: '+p)
    require(not re.search(r'(^|/)(uploads?|attachments?|private|runtime|node_modules)(/|$)',p,re.I),'Private data or attachments: '+p)
    if p.endswith('.md'):
        s=f.read_text(encoding='utf-8');parser=Tags();parser.feed(s)
        require(all(v==0 for v in parser.depth.values()),'Unclosed HTML block: '+p)
        require(len(parser.ids)==len(set(parser.ids)),'Duplicate HTML id: '+p)
        # Remove code fences so example addresses are not treated as documentation links.
        without=re.sub(r'```.*?```','',s,flags=re.S)
        urls=parser.links+re.findall(r'(?<!!)\[[^\]]+\]\(([^\s)]+)(?:\s+"[^"]*")?\)',without)+re.findall(r'!\[[^\]]*\]\(([^\s)]+)\)',without)
        for url in urls:local_link(f,url)
readme=(R/'README.md').read_text(encoding='utf-8')
require(len(re.findall(r'^## ',readme,re.M))==11,'README must have 11 H2 sections')
anchors=['overview','screens','architecture','structure','public','workspaces','administration','backend','technologies','database','history']
require(all('id="'+a+'"' in readme for a in anchors),'README anchors incomplete')
menu=readme.split('<a id="sections"></a>',1)[1].split('</table>',1)[0]
require(menu.count('<td ')==12,'README menu must have 12 cells')
require(menu.count('<tr>')==3,'README menu must have 3 rows')
require('width="112"' in readme and 'width="900"' in readme,'README brand/gallery sizes')
db=json.loads((R/'database/catalog.json').read_text(encoding='utf-8'))
require(len(db['tables'])==6,'DB table count')
require(sum(len(t['columns']) for t in db['tables'])==48,'DB column count')
require(sum(t['rows'] for t in db['tables'])==4211,'DB row count')
schema=(R/'database/schema.sql').read_text(encoding='utf-8')
dump=(R/'database/demo.sql').read_text(encoding='utf-8')
require(len(re.findall(r'CREATE TABLE ',schema))==6,'Schema must contain 6 base tables')
require(not re.search(r'CREATE\s+(?:ALGORITHM.*?\s)?VIEW\s',schema,re.I),'Unexpected view')
require(len(re.findall(r'FOREIGN KEY',schema))==6,'FK count')
require(len(re.findall(r'CREATE TABLE ',dump))==6 and 'INSERT INTO' in dump,'Full demo dump missing')
require(not re.search(r'^\s*(?:CREATE DATABASE|USE )',dump,re.M|re.I),'Dump fixes the database name')
screens=json.loads((R/'docs/SCREENSHOT_CATALOG.json').read_text(encoding='utf-8'))
items=screens['screenshots'] if isinstance(screens,dict) else screens
require(len(items)==71,'Screenshot count')
for s in items:require((R/s['file']).is_file(),'Missing screenshot '+s['file'])
cur=json.loads((R/'web/includes/exercise-curriculum.json').read_text(encoding='utf-8'))
require(len(cur['languages'])==12 and len(cur['exercises'])==300,'Actual practice bank count')
require(len({e['id'] for e in cur['exercises']})==300,'Duplicate practice IDs')
require('300' in (R/'docs/DEMO.md').read_text(encoding='utf-8'),'Practice total not documented')
svgs=list((R/'docs/assets').glob('readme-*.svg'));require(len(svgs)==5,'Exactly 5 diagrams expected')
for f in svgs:
    root=ET.parse(f).getroot();require('viewBox' in root.attrib,'SVG viewBox missing')
    ids=[]
    for e in root.iter():
        tag=e.tag.split('}')[-1];require(tag not in ['script','foreignObject'],'Unsafe SVG '+f.name)
        if 'id' in e.attrib:ids.append(e.attrib['id'])
        for k,v in e.attrib.items():
            require(not k.startswith('on'),'SVG event handler')
            if k.endswith('href'):require(v.startswith('#'),'External SVG dependency')
    require(len(ids)==len(set(ids)),'Duplicate SVG ids: '+f.name)
asset=json.loads((R/'docs/ASSET_SOURCES.json').read_text(encoding='utf-8'))
for a in asset['photos']:require(hashlib.sha256((R/a['file']).read_bytes()).hexdigest()==a['sha256'],'Photo SHA mismatch')
subprocess.run([sys.executable,str(R/'tools/inventory.py'),'--check'],check=True)
if errors:
    print('\n'.join('FAIL: '+e for e in errors));raise SystemExit(1)
print(f'PASS: {links} local documentation links; 5 diagrams; 71 screenshots; 6 base tables / 48 columns / 6 FK; LF and inventory')
