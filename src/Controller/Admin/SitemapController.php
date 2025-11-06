<?php

namespace App\Controller\Admin;

use Cake\Cache\Cache;
use Cake\Datasource\ConnectionManager;
use Cake\Event\Event;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\I18n\Time;
use Cake\Mailer\MailerAwareTrait;
use DOMDocument;
use Cake\ORM\TableRegistry;

/**
 * @property \App\Model\Table\UsersTable $Users
 */
class SitemapController extends AppAdminController
{
    use MailerAwareTrait;
	
    public function index()
    {
		
		if ($this->getRequest()->is('post')) {
			$sitemap = $this->Sitemap->newEntity();
            $sitemap = $this->Sitemap->patchEntity($sitemap, $this->getRequest()->getData());

            if ($this->Sitemap->save($sitemap)) {
                $this->Flash->success(__('Sitemap Agregada.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Error No se pudo agregar el sitemap.'));
        }
		
        $query = $this->Sitemap->find();
        $sitemap = $this->paginate($query);
		
        $this->set('sitemap', $sitemap);
		
    }
	
	public function reload($id_sitemap = null)
    {
        if (!$id_sitemap) {
            throw new NotFoundException(__('ID Invalido'));
        }
        
		$sitemap = $this->Sitemap->findById($id_sitemap)->first();
		 
		$xml = $sitemap->sitemap;
		$DomDocument = new DOMDocument();
		$DomDocument->preserveWhiteSpace = false;
		$testXML = file_get_contents($xml);
		$DomDocument->loadXML($testXML);
		$DomNodeList = $DomDocument->getElementsByTagName('loc');
		
		$arr_links = array();
		$arr_links_sitemap = array();
		$arr_links_diff = array();
		
		$conn = ConnectionManager::get('default');
		$stmt = $conn->execute('SELECT suggestedlinks.link FROM suggestedlinks where suggestedlinks.sitemap_id = '.$id_sitemap.';');
		$arr_sugg = $stmt->fetchAll();
		
		
		foreach($arr_sugg as $lk) {
			$arr_links_sitemap[] = trim($lk[0]);
		}
		foreach($DomNodeList as $url) {
			$arr_links[] = trim($url->nodeValue);
		}
		
		$arr_links_diff = array_unique(array_diff($arr_links, $arr_links_sitemap));

		$query = $this->Sitemap->Suggestedlinks->query(); 
		$j = 0;
		foreach ($arr_links_diff as $item_link) {
			$site_html=  file_get_contents($item_link);
			$matches=null;
			preg_match_all('~<\s*meta\s+property="(og:[^"]+)"\s+content="([^"]*)~i',$site_html,$matches);
			$ogtags=array();
			for($i=0;$i<count($matches[1]);$i++)
			{
				$ogtags[$matches[1][$i]]=$matches[2][$i];
			}
			$title = (isset($ogtags['og:title'])?$ogtags['og:title']:'');
			$image = (isset($ogtags['og:image'])?$ogtags['og:image']:'');
			if($title == "" and $image == ""){
				$query
					->insert(['title', 'link', 'image', 'sitemap_id', 'active'])
					->values([
						'title' => $title, 
						'link' => $item_link,
						'image' => $image,
						'sitemap_id' => $id_sitemap,
						'active' => 0
					]);
			}else{
				$query
					->insert(['title', 'link', 'image', 'sitemap_id', 'active'])
					->values([
						'title' => $title, 
						'link' => $item_link,
						'image' => $image,
						'sitemap_id' => $id_sitemap,
						'active' => 1
					]);
			}
			$j++;
			if($j == 50){
				break;
			}
		}
		$query->execute();
		
		return $this->redirect(['action' => 'index']);
    }
	
	public function links()
    {
		
		if ($this->getRequest()->is('post')) {
			$suggestedlinks = $this->Sitemap->Suggestedlinks->newEntity();
            $suggestedlinks = $this->Sitemap->Suggestedlinks->patchEntity($suggestedlinks, $this->getRequest()->getData());

            if ($this->Sitemap->Suggestedlinks->save($suggestedlinks)) {
                $this->Flash->success(__('Link Agregado.'));
                return $this->redirect(['action' => 'links']);
            }
            $this->Flash->error(__('Error No se pudo agregar el link.'));
        }
		
        $query = $this->Sitemap->Suggestedlinks->find()->where(['active' => 1]);
        $suggestedlinks = $this->paginate($query);
		
        $this->set('suggestedlinks', $suggestedlinks);
		
    }
	
	public function deletelink($id = null)
    {
        if (!$id) {
            throw new NotFoundException(__('ID Invalido'));
        }
        //$links = $this->Sitemap->Suggestedlinks->findById($id)->first();
		$sugg= TableRegistry::get('Suggestedlinks');
		$sugglink = $sugg->get($id);
        if (!$sugglink) {
            throw new NotFoundException();
        }
		$sugglink->active = 0;
		if ($sugg->save($sugglink)) {
			$this->Flash->success(__('Link Eliminado.'));
			return $this->redirect(['action' => 'links']);
		}else{
			$this->Flash->error(__('No se pudo eliminar el link.'));
			return $this->redirect(['action' => 'links']);
		}
    }
}
