db = db.getSiblingDB('cfepmp');

db.users.deleteMany({});
db.formations.deleteMany({});
db.sessions.deleteMany({});
db.articles.deleteMany({});
db.actualites.deleteMany({});
db.evenements.deleteMany({});

const adminId = ObjectId();
const formateurId = ObjectId();
const formationId = ObjectId();
const sessionId = ObjectId();

db.users.insertMany([
  {
    _id: adminId,
    nom: 'Admin',
    prenom: 'CFPEMP',
    email: 'admin@cfpemp.cd',
    mot_de_passe: '$2y$10$M8Q9NPzAbj/LhhZF2rGMZuiK0RofjeMgr2rVot/C.VCPNcnjR2j0m',
    telephone: '+243000000000',
    role: 'admin',
    statut: 'actif',
    photo_profil: '',
    date_creation: new Date(),
    date_modification: new Date()
  },
  {
    _id: formateurId,
    nom: 'Mbuyi',
    prenom: 'Patrick',
    email: 'formateur@cfpemp.cd',
    mot_de_passe: '$2y$10$M8Q9NPzAbj/LhhZF2rGMZuiK0RofjeMgr2rVot/C.VCPNcnjR2j0m',
    telephone: '+243000000001',
    role: 'formateur',
    statut: 'actif',
    photo_profil: '',
    profil_formateur: {
      specialites: ['Marches publics', 'Controle et audit'],
      biographie: 'Intervenant specialise dans la passation, le controle et le suivi des marches publics.',
      cv_url: ''
    },
    date_creation: new Date(),
    date_modification: new Date()
  }
]);

db.formations.insertOne({
  _id: formationId,
  titre: 'Fondamentaux de la commande publique',
  description: 'Formation pratique sur le cadre legal, les procedures, la passation et le suivi des marches publics en RDC.',
  programme: ['Cadre institutionnel', 'Preparation du dossier', 'Evaluation des offres', 'Execution et controle'],
  duree: '30 heures',
  statut: 'publie',
  image_couverture: '',
  formateurs: [{ formateur_id: formateurId, nom: 'Mbuyi', prenom: 'Patrick' }],
  date_creation: new Date()
});

db.sessions.insertOne({
  _id: sessionId,
  formation: { formation_id: formationId, titre: 'Fondamentaux de la commande publique', image_couverture: '' },
  formateur: { formateur_id: formateurId, nom: 'Mbuyi', prenom: 'Patrick' },
  date_debut: new Date('2026-07-13'),
  date_fin: new Date('2026-07-24'),
  capacite_max: 20,
  places_occupees: 0,
  statut: 'ouverte',
  date_creation: new Date()
});

db.articles.insertOne({
  titre: 'Pourquoi renforcer les competences en commande publique ?',
  contenu: 'La qualite des marches publics depend de la competence des acteurs impliques, de la preparation des dossiers et du respect des procedures.',
  image: '',
  statut: 'publie',
  date_creation: new Date()
});

db.actualites.insertOne({
  titre: 'Ouverture des inscriptions',
  contenu: 'Les inscriptions aux prochaines sessions de formation CFPEMP sont ouvertes.',
  image: '',
  date_creation: new Date()
});

db.evenements.insertOne({
  titre: 'Seminaire sur la reforme des marches publics',
  description: 'Rencontre technique autour des exigences de conformite et de performance.',
  date_evenement: new Date('2026-08-05'),
  lieu: 'Kinshasa',
  statut: 'actif'
});
