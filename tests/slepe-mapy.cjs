const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const root=path.resolve(__dirname,'..');
const {MapQuiz,shuffled}=require(root+'/assets/slepa-mapa.js');
for(const folder of ['mapa-mesta','mapa-reky','mapa-narodni-parky','mapa-pohori']) {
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
