<?php

namespace App\Controller;

use App\Entity\Project;
use App\Form\ProjectType;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/{_locale}/project', requirements: ['_locale' => 'en|fr'])]
#[IsGranted('ROLE_USER')]
class ProjectController extends AbstractController
{
    #[Route('/', name: 'app_project_index')]
    public function index(
        Request $request,
        ProjectRepository $repo,
        PaginatorInterface $paginator
    ): Response {
        $title = $request->query->get('title');
        $status = $request->query->get('status');
        $filename = $request->query->get('filename');

        $query = $repo->filterProjectsQuery($title, $status, $filename);

        $projects = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            6
        );

        return $this->render('project/index.html.twig', [
            'projects' => $projects,
        ]);
    }

    #[Route('/new', name: 'app_project_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $project = new Project();
        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // IMAGE
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $imageName = uniqid() . '.' . $imageFile->guessExtension();
                $imageFile->move(
                    $this->getParameter('kernel.project_dir') . '/public/uploads',
                    $imageName
                );
                $project->setImage('/uploads/' . $imageName);
            }

            // PDF ou URL
            $pdfFile = $form->get('filename')->getData();
            $url = $form->get('filename_url')->getData();

            if ($pdfFile) {
                $pdfName = uniqid() . '.' . $pdfFile->guessExtension();
                $pdfFile->move(
                    $this->getParameter('kernel.project_dir') . '/public/uploads',
                    $pdfName
                );
                $project->setFilename($pdfName);
            } elseif ($url) {
                $project->setFilename($url);
            }

            $em->persist($project);
            $em->flush();

            return $this->redirectToRoute('app_project_index', [
                '_locale' => $request->getLocale()
            ]);
        }

        return $this->render('project/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_project_show')]
    public function show(Project $project): Response
    {
        return $this->render('project/show.html.twig', [
            'project' => $project,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_project_edit')]
    public function edit(Request $request, Project $project, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $imageName = uniqid() . '.' . $imageFile->guessExtension();
                $imageFile->move(
                    $this->getParameter('kernel.project_dir') . '/public/uploads',
                    $imageName
                );
                $project->setImage('/uploads/' . $imageName);
            }

            $pdfFile = $form->get('filename')->getData();
            $url = $form->get('filename_url')->getData();

            if ($pdfFile) {
                $pdfName = uniqid() . '.' . $pdfFile->guessExtension();
                $pdfFile->move(
                    $this->getParameter('kernel.project_dir') . '/public/uploads',
                    $pdfName
                );
                $project->setFilename($pdfName);
            } elseif ($url) {
                $project->setFilename($url);
            }

            $em->flush();

            return $this->redirectToRoute('app_project_index', [
                '_locale' => $request->getLocale()
            ]);
        }

        return $this->render('project/edit.html.twig', [
            'form' => $form->createView(),
            'project' => $project,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_project_delete', methods: ['POST'])]
    public function delete(Request $request, Project $project, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $project->getId(), $request->request->get('_token'))) {
            $em->remove($project);
            $em->flush();
        }

        return $this->redirectToRoute('app_project_index', [
            '_locale' => $request->getLocale()
        ]);
    }
}