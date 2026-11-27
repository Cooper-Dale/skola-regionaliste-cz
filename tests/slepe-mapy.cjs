const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const root=path.resolve(__dirname,'..');
const {MapQuiz,shuffled}=require(root+'/assets/slepa-mapa.js');
for(const folder of ['mapa-mesta','mapa-reky','mapa-narodni-parky','mapa-pohori','mapa-kraje']) {
 const data=JSON.parse(fs.readFileSync(path.join(root,folder,'mapa.json'),'utf8'));
 assert.equal(new Set(data.items.map(i=>i.id)).size,data.items.length);
 for(const item of data.items) {
  assert(item.name&&item.hint&&item.fact);
  assert(item.anchor[0]>=0&&item.anchor[0]<=920);
  assert(item.anchor[1]>=0&&item.anchor[1]<=580);
  if(item.kind!=='city')assert(item.path.startsWith('M'));
 }
 for(const mode of ['find','name']) {
  const quiz=new MapQuiz(data.items,()=>0.37);
  quiz.start(mode);
  assert.equal(new Set(quiz.queue).size,data.items.length);
  assert.equal(quiz.next(),false);
  const original=[...quiz.queue];
  while(!quiz.finished) {
   assert.equal(quiz.choices.length,4);
   assert.equal(new Set(quiz.choices).size,4);
   assert(quiz.choices.includes(quiz.current.id));
   const pos=quiz.position;
   if(pos===0) {quiz.answer(data.items.find(i=>i.id!==quiz.current.id).id);}
   else if(pos===1) {assert(quiz.hint());quiz.answer(quiz.current.id);}
   else if(pos===2) {quiz.answer(null);}
   else quiz.answer(quiz.current.id);
   assert.equal(quiz.answer(quiz.current.id),false);
   assert.equal(quiz.hint(),false);
   assert(quiz.next());
  }
  assert.equal(quiz.score,data.items.length-3);
  assert.deepEqual(quiz.mistakes,original.slice(0,3));
  assert.equal(quiz.answer(null),false);
  const retry=[...quiz.mistakes];quiz.start(mode,retry);
  assert.equal(quiz.queue.length,3);
  while(!quiz.finished){quiz.answer(quiz.current.id);quiz.next();}
  assert.equal(quiz.score,3);assert.deepEqual(quiz.mistakes,[]);
  quiz.mode='study';assert.equal(quiz.answer(data.items[0].id),false);
 }
 console.log(folder+': data, both quiz modes, assistance, duplicate clicks, results and targeted retry OK');
}
assert.deepEqual(shuffled([1,2,3],()=>0),[2,3,1]);
const cities=JSON.parse(fs.readFileSync(path.join(root,'mapa-mesta/mapa.json'),'utf8'));
assert.equal(cities.items.length,35);
assert.equal(cities.items.filter(item=>item.regional).length,13);
assert(cities.selectable);
for(const size of [1,2,3,5,13,35]) {
 const ids=cities.items.slice(-size).map(item=>item.id);
 const quiz=new MapQuiz(cities.items,()=>.41);quiz.start('name',ids);
 assert.equal(quiz.queue.length,size);
 while(!quiz.finished) {
  assert.equal(quiz.choices.length,Math.min(4,size));
  assert(quiz.choices.every(id=>ids.includes(id)));
  const excluded=cities.items.find(item=>!ids.includes(item.id));
  if(excluded)assert.equal(quiz.answer(excluded.id),false);
  quiz.answer(quiz.current.id);quiz.next();
 }
 assert.equal(quiz.score,size);
}
const selected=cities.items.slice(0,5).map(item=>item.id);
const retryQuiz=new MapQuiz(cities.items,()=>.4);
retryQuiz.start('find',[selected[0]],selected);
assert.equal(retryQuiz.queue.length,1);
assert.equal(retryQuiz.pool.length,5);
assert.equal(retryQuiz.answer(selected[1]),true);
assert.equal(retryQuiz.score,0);
assert.throws(()=>new MapQuiz(cities.items).start('name',[]),RangeError);
assert.throws(()=>new MapQuiz(cities.items).start('find',['missing']),RangeError);
for(const folder of ['mapa-pohori','mapa-reky']) {
 const data=JSON.parse(fs.readFileSync(path.join(root,folder,'mapa.json'),'utf8'));
 for(const item of data.items) {
  assert(item.details.length>=2);
  assert(item.sources.length>0);
  assert(item.sources.every(source=>source.url.startsWith('https://')));
  if(folder==='mapa-pohori')assert(item.peak.name&&item.peak.elevationM>0);
  else {assert(item.lengthKm>0);assert.equal(item.details.length,3);assert(item.details[0][1].includes('≈'));}
 }
}
console.log('Custom city subsets (1–35), excluded answers, retry distractors, empty selections and enriched facts OK');

const regions=JSON.parse(fs.readFileSync(path.join(root,'mapa-kraje/mapa.json'),'utf8'));
assert.equal(regions.items.length,14);
assert.equal(new Set(regions.items.map(item=>item.nuts3)).size,14);
for(const region of regions.items) {
 assert.equal(region.kind,'region');
 assert(region.areaKm2>0&&region.seat);
 assert(region.details.some(([label])=>label==='Rozloha'));
 assert(region.sources.some(source=>source.url.startsWith('https://csu.gov.cz/')));
 assert(region.sources.some(source=>source.url.startsWith('https://cs.wikipedia.org/wiki/')));
}
const prague=regions.items.find(item=>item.nuts3==='CZ010');
const central=regions.items.find(item=>item.nuts3==='CZ020');
assert.equal(prague.areaKm2,496);
assert(central.seat.includes('Praha')&&central.seat.includes('nepatří'));
assert(central.path.split('Z').filter(Boolean).length>=2,'Central Bohemia must preserve the Prague hole');
console.log('All 14 regions, Prague exception, supplementary facts and sources OK');
